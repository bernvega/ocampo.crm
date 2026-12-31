<?php

namespace App\Analytics\Services;

use App\Analytics\DTOs\UserDailyActivityDTO;
use App\Analytics\DTOs\UserDailyAgreementDTO;
use App\Analytics\DTOs\UserDailyManagementDTO;
use App\Analytics\DTOs\UserDailySummaryDTO;
use App\Analytics\Registry\UserBucketRegistry;
use App\Analytics\Repositories\UserDailyActivityRepository;
use App\Services\ConfigDatabaseService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class UserDailyActivityService
{
    public function __construct(
        private readonly UserBucketRegistry $registry,
        private readonly ConfigDatabaseService $databaseService,
        private readonly UserDailyActivityRepository $repository
        )
    {
    }

    public function getActivity(int $userId, string $userName, CarbonImmutable $date): UserDailyActivityDTO {

        $managements = $this->getManagements(
            userId: $userId,
            date: $date
        );

        $agreements = $this->getAgreements(
            userId: $userId,
            date: $date
        );

        $summary = $this->buildSummary(
            managements: $managements,
            agreements: $agreements
        );

        return new UserDailyActivityDTO(
            userId: $userId,
            userName: $userName,
            date: $date,
            summary: $summary,
            managements: $managements,
            agreements: $agreements,            
            dictamens: collect(),
            hourlyActivity: collect()
        );
    }
    

    public function getManagements(int $userId,CarbonImmutable $date): Collection {

        $managements = collect();

        $assignments = $this->registry->assignments(
            $userId
        );

        foreach ($assignments as $assignment) {

            $this->databaseService->setCurrentDatabase($assignment->bucket);

            $rows = $this->repository->getManagements(
                bucketUserId: (int) $assignment->bucket_user_id,
                date: $date
            );

            foreach ($rows as $row) {
                $managements->push(
                    new UserDailyManagementDTO(
                        bucketId: (int) $assignment->bucket_id,
                        bucketName: (string) $assignment->bucket->name,
                        bucketUserId: (int) $assignment->bucket_user_id,
                        account: (string) $row->CUENTA,
                        clientName: (string) $row->NOMBRE,
                        date: CarbonImmutable::parse(
                            $row->FECHAGESTION
                        ),
                        comment: (string) $row->GESTION,
                        actionCode: (string) $row->CA,
                        resultCode: (string) $row->CR,
                        resultDescription: $row->DESCRIBE,
                        contact: $row->CONTACTO,
                        inout:$row->ES,
                        source:$row->ORIGEN,
                    )
                );
            }
        }

        return $managements
            ->sortBy(
                fn (UserDailyManagementDTO $item) =>
                    $item->date
            )
            ->values();
    }

    private function mapManagement(object $row,object $assignment) {
        return new UserDailyManagementDTO(
            bucketId: (int) $assignment->bucket_id,
            bucketUserId: (int) $assignment->bucket_user_id,
            date: CarbonImmutable::parse($row->FECHAGESTION),
            actionCode: (string) $row->CA,
            resultCode: (string) $row->CR,
            resultDescription: (string) $row->DESCRIBE,
            contact: (bool) $row->CONTACTO
        );
    }

    private function buildSummary(Collection $managements,Collection $agreements): UserDailySummaryDTO {
        if ($managements->isEmpty()) {

            $saldo = $agreements->sum(
                fn (UserDailyAgreementDTO $agreement) =>
                    $agreement->balance
            );

            $importe = $agreements->sum(
                fn (UserDailyAgreementDTO $agreement) =>
                    $agreement->amount
            );

            return new UserDailySummaryDTO(
                gestiones: 0,
                cuentas:0,
                contactos:0,
                convenios: $agreements->count(),
                saldo: (float) $saldo,
                importe: (float) $importe,
                productividad: 0,                
                firstActivity: null,
                lastActivity: null,
                workedMinutes: 0
            );
        }

        $firstActivity = $managements
            ->first()
            ->date;

        $lastActivity = $managements
            ->last()
            ->date;


        $cuentasTrabajadas = $managements
            ->pluck('account')
            ->filter()
            ->unique()
            ->count();
                        

        $workedMinutes = $firstActivity->diffInMinutes(
            $lastActivity
        );

        $contactos = $managements->filter(
                fn (UserDailyManagementDTO $management) =>
                    $management->contact === true
        )
        ->count();

        $convenios = $agreements->count();        

        $saldo = $agreements->sum(
            fn (UserDailyAgreementDTO $agreement) =>
                $agreement->balance
        );

        $importe = $agreements->sum(
            fn (UserDailyAgreementDTO $agreement) =>
                $agreement->amount
        );

        $productividad = $contactos > 0 ? ($convenios / $contactos) * 100 : 0;


        return new UserDailySummaryDTO(
            gestiones: $managements->count(),
            contactos: $contactos,
            cuentas: $cuentasTrabajadas,
            convenios: $convenios,
            saldo: (float) $saldo,
            importe: (float) $importe,
            productividad: round($productividad, 2),            
            firstActivity: $firstActivity,
            lastActivity: $lastActivity,
            workedMinutes: $workedMinutes
        );
    }


    public function getAgreements(int $userId,CarbonImmutable $date): Collection {

        $agreements = collect();

        $assignments = $this->registry->assignments(
            $userId
        );

        foreach ($assignments as $assignment) {

            $this->databaseService->setCurrentDatabase($assignment->bucket);

            $rows = $this->repository->getAgreements(
                bucketUserId: (int) $assignment->bucket_user_id,
                date: $date
            );

            foreach ($rows as $row) {
                $agreements->push(
                    new UserDailyAgreementDTO(

                        bucketId: (int) $assignment->bucket_id,

                        bucketUserId: (int) $assignment->bucket_user_id,

                        bucketName: (string) $assignment->bucket->name,

                        clientId: (int) $row->CLIENTE,

                        clientName: (string) $row->NOMBRE,

                        number: (int) $row->NUMERO,

                        account: (string) $row->CUENTA,

                        balance: (float) $row->SALDO,

                        amount: (float) $row->IMPORTE,

                        term: (int) $row->PLAZO,

                        date: CarbonImmutable::parse(
                            $row->FECHA
                        ),

                        firstPaymentDate: $row->FECHAPAGO1
                            ? CarbonImmutable::parse($row->FECHAPAGO1)
                            : null,

                        status: (string) $row->STATUS

                    )
                );
            }
        }

        return $agreements
            ->sortBy(
                fn (UserDailyAgreementDTO $agreement) =>
                    $agreement->date
            )
            ->values();
    }





}