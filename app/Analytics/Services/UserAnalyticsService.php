<?php

namespace App\Analytics\Services;

use App\Analytics\Calculators\AverageCalculator;
use App\Analytics\Calculators\ProductivityCalculator;
use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\UserSummaryDTO;
use App\Analytics\Repositories\UserBucketSummaryRepository;
use App\Models\User;
use App\Services\ConfigDatabaseService;

class UserAnalyticsService
{
    public function __construct(
        protected ConfigDatabaseService $databaseService,
        protected UserBucketSummaryRepository $repository,
        protected ProductivityCalculator $productivityCalculator,
        protected AverageCalculator $averageCalculator
    ) {
    }

    /**
     * Obtiene las métricas de un gestor desde el bucket actualmente configurado.
     *
     * IMPORTANTE:
     * Antes de invocar este método debe haberse configurado la conexión
     * 'bucket_connection' mediante ConfigDatabaseService.
     */

    public function getSummary(User $user, UserAnalyticsCriteriaDTO $filter ): UserSummaryDTO {

        $gestiones = 0;
        $contactos = 0;
        $convenios = 0;

        $diasLaborados = [];

        $user->load(['bucketAssignments.bucket']);


        foreach ($user->bucketAssignments as $assignment) {

            if (!$assignment->bucket) {
                continue;
            }

            $this->databaseService->setCurrentDatabase(
                $assignment->bucket
            );

            $bucketSummary = $this->repository->getSummary(
                gestor: $assignment->bucket_user_id,
                filter: $filter
            );

            $gestiones += $bucketSummary->gestiones;
            $contactos += $bucketSummary->contactos;
            $convenios += $bucketSummary->convenios;

            $diasLaborados = array_merge(
                $diasLaborados,
                $bucketSummary->diasLaborados
            );
        }

        $diasLaborados = array_unique($diasLaborados);
        $totalDiasLaborados = count($diasLaborados);

        return new UserSummaryDTO(
            comments: $gestiones,
            dailyAverage: $this->averageCalculator->calculate(
                $gestiones,
                $totalDiasLaborados
            ),
            agreements: $convenios,
            contacts: $contactos,
            productivity: $this->productivityCalculator->calculate(
                $contactos,
                $convenios
            )
        );

    }
}