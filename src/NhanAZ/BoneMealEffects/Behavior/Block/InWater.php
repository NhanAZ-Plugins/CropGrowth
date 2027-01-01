<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Behavior\Block;

use NhanAZ\BoneMealEffects\Main;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\math\Facing;
use function in_array;

class InWater implements Listener {

	/** @priority MONITOR */
	public function onPlayerInteract(PlayerInteractEvent $event) : void {
		$block = $event->getBlock();
		if (Main::isUseBoneMeal($event)) {
			$blocksForAquaticPlants = [
				BlockTypeIds::CLAY,
				BlockTypeIds::GRAVEL,
				BlockTypeIds::RED_SAND,
				BlockTypeIds::SAND
			];
			if (!in_array($block->getTypeId(), $blocksForAquaticPlants, true)) {
				return;
			}
			$above = $block->getSide(Facing::UP);
			if (in_array($above->getTypeId(), Main::aquaticPlantsTypeIds(), true) && Main::isInWater($above)) {
				Main::onGrow($block);
			}
		}
	}
}
