<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Behavior\Plant;

use NhanAZ\BoneMealEffects\Main;
use pocketmine\block\Sapling as ServerSapling;
use pocketmine\event\block\StructureGrowEvent;
use pocketmine\event\Listener;

class Sapling implements Listener {

	/** @priority MONITOR */
	public function onStructureGrow(StructureGrowEvent $event) : void {
		$block = $event->getBlock();
		if ($event->getPlayer() !== null && $block instanceof ServerSapling) {
			Main::onGrow($block);
		}
	}
}
