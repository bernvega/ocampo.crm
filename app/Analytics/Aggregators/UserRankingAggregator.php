<?php

namespace App\Analytics\Aggregators;

use App\Analytics\DTOs\UserRankingDTO;
use App\Analytics\DTOs\UserBucketRankingItemDTO;
use App\Analytics\DTOs\UserRankingItemDTO;
use App\Analytics\Registry\UserBucketRegistry;
use App\Analytics\Support\UserConsolidatedRankingItem;
use Illuminate\Support\Collection;

class UserRankingAggregator
{
    /**
     * @var Collection<int, ConsolidatedRankingItem>
     */
    private Collection $totals;

    public function __construct(
        private readonly UserBucketRegistry $registry
    ) {
        $this->totals = collect();
    }

    /**
     * @param Collection<int, UserBucketRankingItemDTO> $items
     */
    public function merge(Collection $items): void
    {
        foreach ($items as $item) {
            $this->mergeItem($item);
        }
    }

    private function mergeItem(
        UserBucketRankingItemDTO $item
    ): void {

        $userId = $this->registry->userId(
            $item->bucketId,
            $item->bucketUserId
        );

        if ($userId === null) {
            return;
        }

        if (!$this->totals->has($userId)) {

            $this->totals->put(
                $userId,
                new UserConsolidatedRankingItem(
                    userId: $userId,
                    value: 0
                )
            );

        }

        $this->totals
            ->get($userId)
            ->add($item->value);
    }

    /**
     * @param Collection<int,\App\Models\User> $users
     */
    public function build(
        int $currentUserId,
        Collection $users,
        int $top = 10
    ): UserRankingDTO {

        $ranking = $this->totals
            ->sortByDesc(fn (UserConsolidatedRankingItem $item) => $item->value)
            ->values();

        $topItems = collect();

        $current = null;

        $position = 0;
        $index = 0;
        $lastValue = null;

        foreach ($ranking as $item) {

            $index++;
            if ($lastValue !== $item->value) {

                $position = $index;
                $lastValue = $item->value;

            }

            $user = $users->get($item->userId);

            if (!$user) {
                continue;
            }

            $rankingItem = new UserRankingItemDTO(

                userId: $user->id,

                user: $user->name,

                value: $item->value,

                position: $position,

                current: $user->id === $currentUserId

            );

            if ($rankingItem->current) {
                $current = $rankingItem;
            }

            if ($topItems->count() < $top) {
                $topItems->push($rankingItem);
            }
        }

        return new UserRankingDTO(

            top: $topItems,

            current: $current,

            totalUsers: $ranking->count()

        );
    }
}