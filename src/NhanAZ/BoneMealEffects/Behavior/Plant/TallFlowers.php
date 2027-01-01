<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Behavior\Plant;

use NhanAZ\BoneMealEffects\Main;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\DoublePlant;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use function in_array;

class TallFlowers implements Listener {

	/** @priority MONITOR */
	public function onPlayerInteract(PlayerInteractEvent $event) : void {
		$block = $event->getBlock();
		if (Main::isUseBoneMeal($event) && $block instanceof DoublePlant && $block->isValidHalfPlant() &&
			in_array($block->getTypeId(), [
				BlockTypeIds::LILAC,
				BlockTypeIds::PEONY,
				BlockTypeIds::ROSE_BUSH,
				BlockTypeIds::SUNFLOWER
			], true)) {
			Main::onGrow($block);
		}
	}
}
