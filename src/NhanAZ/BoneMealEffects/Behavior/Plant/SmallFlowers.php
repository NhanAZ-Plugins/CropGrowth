<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Behavior\Plant;

use NhanAZ\BoneMealEffects\Main;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use function in_array;

final class SmallFlowers implements Listener {

	private const TYPES = [
		BlockTypeIds::ALLIUM, BlockTypeIds::AZURE_BLUET, BlockTypeIds::BLUE_ORCHID,
		BlockTypeIds::CORNFLOWER, BlockTypeIds::DANDELION, BlockTypeIds::LILY_OF_THE_VALLEY,
		BlockTypeIds::ORANGE_TULIP, BlockTypeIds::OXEYE_DAISY, BlockTypeIds::PINK_TULIP,
		BlockTypeIds::POPPY, BlockTypeIds::RED_TULIP, BlockTypeIds::WHITE_TULIP
	];

	/** @priority MONITOR */
	public function onPlayerInteract(PlayerInteractEvent $event) : void {
		$block = $event->getBlock();
		if (!Main::isUseBoneMeal($event) || !in_array($block->getTypeId(), self::TYPES, true)) {
			return;
		}

		// BDS spreads small flowers onto nearby grass. Axolotl-PM has no native
		// spread handler, so check for a possible surface without changing blocks.
		$position = $block->getPosition();
		$world = $position->getWorld();
		$x = $position->getFloorX();
		$y = $position->getFloorY();
		$z = $position->getFloorZ();
		// Adjacent grass is common on flat terrain. Keep the full search as a fallback.
		foreach ([[0, -1], [1, 0], [0, 1], [-1, 0]] as [$dx, $dz]) {
			if ($world->isInWorld($x + $dx, $y, $z + $dz) &&
				$world->getBlockAt($x + $dx, $y - 1, $z + $dz, true, false)->getTypeId() === BlockTypeIds::GRASS &&
				$world->getBlockAt($x + $dx, $y, $z + $dz, true, false)->getTypeId() === BlockTypeIds::AIR) {
				Main::onGrow($block);
				return;
			}
		}
		for ($dy = -1; $dy <= 3; ++$dy) {
			for ($dx = -3; $dx <= 3; ++$dx) {
				for ($dz = -3; $dz <= 3; ++$dz) {
					$surfaceY = $y - $dy;
					if ($world->isInWorld($x + $dx, $surfaceY + 1, $z + $dz) &&
						$world->getBlockAt($x + $dx, $surfaceY, $z + $dz, true, false)->getTypeId() === BlockTypeIds::GRASS &&
						$world->getBlockAt($x + $dx, $surfaceY + 1, $z + $dz, true, false)->getTypeId() === BlockTypeIds::AIR) {
						Main::onGrow($block);
						return;
					}
				}
			}
		}
	}
}
