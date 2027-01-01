<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Behavior\Plant;

use NhanAZ\BoneMealEffects\Main;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use function in_array;

class Sapling implements Listener {

	/** @priority MONITOR */
	public function onPlayerInteract(PlayerInteractEvent $event) : void {
		$block = $event->getBlock();
		// BDS emits the effect on an attempted growth even when the tree is
		// blocked. Dark oak has no tree implementation in the pinned server.
		if (Main::isUseBoneMeal($event) && in_array($block->getTypeId(), [
			BlockTypeIds::OAK_SAPLING, BlockTypeIds::BIRCH_SAPLING,
			BlockTypeIds::ACACIA_SAPLING, BlockTypeIds::SPRUCE_SAPLING,
			BlockTypeIds::JUNGLE_SAPLING
		], true)) {
			Main::onGrow($block);
		}
	}
}
