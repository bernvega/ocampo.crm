<?php

namespace App\Services;

use App\Models\TelephonyServer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VicidialServicesFacade
{
    protected $source = 'laravel_central_admin';
    protected $nonDialableStatuses = ['DNC', 'DEC', 'SALE', 'XDROP', 'NI', 'AL', 'B','DROP','XFER','NA'];    

    public function searchNumberInCluster(string $phoneNumber): array
    {
        $cleanPhone = preg_replace('/\D/', '', $phoneNumber);
        $servers = TelephonyServer::where('active', true)->get();
        $analysis = [];
        $allFlatLeads = [];        

        foreach ($servers as $server) {
            $analysis = $this->checkLeadsOnServer($server, $cleanPhone);
            if (($analysis['status'] ?? '') === 'success' && !empty($analysis['dialable_leads'])) {
                foreach ($analysis['dialable_leads'] as $lead) {
                    $allFlatLeads[] = (object) [
                        'lead_id'      => $lead['lead_id'] ?? 'N/A',
                        'list_id'      => $lead['list_id'] ?? 'N/A',
                        'status'       => $lead['status'] ?? 'UNKNOWN',
                        'campaign_id'  => $lead['campaign_id'] ?? 'No vinculada',
                        'campaign_name'  => $lead['campaign_name'] ?? 'No vinculada',
                        'entry_date'   => $lead['entry_date'] ?? '0',
                        'server_name'  => $lead['server_name'] ?? $server->name,
                    ];
                }

            }
        }
        return [
            'phone_searched' => $cleanPhone,
            'leads' => collect($allFlatLeads)
        ];
    }

    private function checkLeadsOnServer(TelephonyServer $server, string $cleanPhone): array
    {
        try {
            $leadIds = $this->getLeadIdsByPhone($server, $cleanPhone);
            if (empty($leadIds)) {
                return ['status' => 'success', 'found' => false, 'dialable_leads' => []];
            }

            $dialableLeads = $this->fetchAndFilterDialableLeads($server, $leadIds);
            return [
                'status' => 'success',
                'found'  => count($dialableLeads) > 0,
                'dialable_leads' => $dialableLeads
            ];

        } catch (\Exception $e) {
            Log::error("Error analizando marcabilidad en {$server->name}: " . $e->getMessage());
            return ['status' => 'error', 'message' => 'Error de conexión en el clúster.'];
        }
    }

    private function getLeadIdsByPhone(TelephonyServer $server, string $cleanPhone): array
    {
        $url = $server->api_url . '?' . http_build_query([
            'user'         => $server->api_user,
            'pass'         => $server->api_password,
            'source'       => $this->source,
            'function'     => 'lead_search',
            'phone_number' => $cleanPhone,
        ]);

        $body = trim(Http::timeout(5)->get($url)->body());

        if (str_contains($body, 'NOTICE: no lead found') || empty($body) || str_contains($body, 'ERROR:')) {
            return [];
        }
        $parts = explode('|', $body);
        if (count($parts) >= 3) {
            $rawIdsString = $parts[2];
            $allIds = explode('-', trim($rawIdsString));
            $cleanIds = array_filter($allIds, function($id) {
                return !empty(trim($id));
            });
            return array_slice($cleanIds, 0, 20);
        }

        return [];
    }

    private function fetchAndFilterDialableLeads(TelephonyServer $server, array $leadIds): array
    {
        $dialableLeads = [];

        foreach ($leadIds as $leadId) {
            $leadDetails = $this->getSingleLeadDetails($server, $leadId);
            if ($leadDetails && $this->isDialable($leadDetails['status'] ?? '')) {
                $listId = $leadDetails['list_id'] ?? null;
                $campaignId = 'No vinculada';
                $campaignName = 'Sin nombre asignado';

                if ($listId) {
                    $campaignInfo = $this->getCampaignByListId($server, $listId);                    
                    $campaignId   = $campaignInfo['campaign_id'];
                    $campaignName = $campaignInfo['campaign_name'];
                }
                $dialableLeads[] = [
                    'lead_id'     => $leadId,
                    'list_id'     => $listId ?? 'N/A',
                    'status'      => $leadDetails['status'] ?? 'N/A',
                    'campaign_id' => $campaignId,
                    'campaign_name' => $campaignName,
                    'entry_date'  => $leadDetails['modify_date'] ?? $leadDetails['entry_date'] ?? 'N/A',
                    'server_name' => $server->name // Útil para saber de qué servidor CRUD vino en tu tabla
                ];
            }
        }
        return $dialableLeads;
    }

    private function getCampaignByListId(TelephonyServer $server, string $listId): array
    {
        $fallback = [
            'campaign_id'   => 'No vinculada',
            'campaign_name' => "Lista {$listId}"
        ];

        try {
            $url = $server->api_url . '?' . http_build_query([
                'user'     => $server->api_user,
                'pass'     => $server->api_password,
                'source'   => $this->source,
                'function' => 'list_info',
                'list_id'  => $listId,
                'header'   => 'NO'
            ]);
            $body = trim(Http::timeout(3)->get($url)->body());
            if (str_contains($body, 'ERROR:') || empty($body)) {
                return $fallback;
            }
            $fields = explode('|', $body);            
            
            if (isset($fields[2]) && !empty(trim($fields[2]))) {
                return [
                    'campaign_id'   => trim($fields[2]),
                    'campaign_name' => isset($fields[1]) ? trim($fields[1]) : "Campaña " . trim($fields[2])
                ];
            }
        } catch (\Exception $e) {
            Log::warning("No se pudo obtener list_info para la lista {$listId} en {$server->name}");
        }
        return $fallback;
    }

    private function getSingleLeadDetails(TelephonyServer $server, string $leadId): ?array
    {
        $url = $server->api_url . '?' . http_build_query([
            'user'     => $server->api_user,
            'pass'     => $server->api_password,
            'source'   => $this->source,
            'function' => 'lead_all_info',
            'lead_id'  => $leadId,
        ]);
        $body = Http::timeout(3)->get($url)->body();
        if (str_contains($body, 'ERROR:') || str_contains($body, 'NOTICE:')) {
            return null;
        }
        return $this->parseLeadAllInfo($body);
    }

    private function isDialable(string $status): bool
    {
        if (empty($status) || $status === 'UNKNOWN') {
            return false;
        }        
        return !in_array($status, $this->nonDialableStatuses);
    }

    private function parseLeadAllInfo(string $rawBody): array
    {
        $data = [];
        if (str_contains($rawBody, '|')) {
            $fields = explode('|', trim($rawBody));
            $data['status']      = $fields[0] ?? 'UNKNOWN';
            $data['list_id']     = $fields[4] ?? 'N/A';
            $data['phone_number']= $fields[7] ?? 'N/A';
            $data['modify_date'] = $fields[26] ?? 'N/A';
            $data['lead_id']     = end($fields);
            $data['campaign_id'] = "Lista " . ($fields[4] ?? 'N/A');
        }

        return $data;
    }


    private function parseVicidialResponse(string $rawBody): array
    {
        $lines = explode("\n", trim($rawBody));
        if (count($lines) < 2) return [];

        $headers = explode("\t", array_shift($lines));
        $records = [];
        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            $values = explode("\t", $line);
            if (count($headers) === count($values)) {
                $records[] = array_combine($headers, $values);
            }
        }
        return $records;
    }    


    public function blockPhoneInPbxServer(string $phone): array
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        $results = [
            'dnc_added'     => false,
            'leadsupdated' => 0,
            'errors'        => []
        ];

        $servers = TelephonyServer::where('active', true)->get();
        foreach ($servers as $server) {

            $searchReport = $this->checkLeadsOnServer($server, $cleanPhone);
            $leadsToUpdate = $searchReport['dialable_leads'];

            Log::info("Search report variable");
            Log::info($searchReport);

            $serverName = $server->name;
            Log::info("Search report variable, just leads to update");
            Log::info($leadsToUpdate);


            try {
                $dncUrl = $server->api_url . '?' . http_build_query([
                    'user'     => $server->api_user,
                    'pass'     => $server->api_password,
                    'source'   => $this->source,
                    'function' => 'add_dnc_phone',
                    'phone_number' => $cleanPhone,
                    'campaign_id'  => 'SYSTEM_INTERNAL' // Bloqueo global para todo el servidor
                ]);
                $dncResponse = trim(Http::timeout(4)->get($dncUrl)->body());
                if (str_contains($dncResponse, 'SUCCESS')) {
                    $results['dnc_added'] = true;
                } else {
                    $results['errors'][] = "DNC API: " . $dncResponse;
                }

                $serverLeads = $leadsToUpdate;
                
                Log::info("Server leads filtered");
                Log::info($serverLeads);

                foreach ($serverLeads as $lead) {
                    $updateUrl = $server->api_url . '?' . http_build_query([
                        'user'        => $server->api_user,
                        'pass'        => $server->api_password,
                        'source'      => $this->source,
                        'function'    => 'update_lead',
                        'lead_id'     => $lead['lead_id'],
                        'status'      => 'DNCL',
                    ]);

                    Log::info("Url to update in pbx server");
                    Log::info($updateUrl);


                    $updateResponse = trim(Http::timeout(3)->get($updateUrl)->body());
                    if (str_contains($updateResponse, 'SUCCESS')) {
                        $results['leadsupdated']++;
                    } else {
                        $results['errors'][] = "Lead #{$lead->lead_id}: " . $updateResponse;
                    }
                }
            } catch (\Exception $e) {
                Log::error("Error procesando bloqueo para {$serverName}: " . $e->getMessage());
                $results['errors'][] = "Excepción de conexión de red.";
            }
        }
        return [
            'message' => "Proceso de aislamiento DNC ejecutado para el número: {$cleanPhone}",
            'data' => $results
        ];
    }


}