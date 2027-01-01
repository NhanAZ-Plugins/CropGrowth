<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Behavior\Plant;

use NhanAZ\BoneMealEffects\Main;
use pocketmine\block\Azalea;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\GlowLichen;
use pocketmine\block\NetherFungus;
use pocketmine\block\Netherrack;
use pocketmine\block\Nylium;
use pocketmine\block\TallGrass;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\math\Facing;
use function count;

class NativeVegetation implements Listener {

	/** @priority MONITOR */
	public function onPlayerInteract(PlayerInteractEvent $event) : void {
		if (!Main::isUseBoneMeal($event)) {
			return;
		}
		$block = $event->getBlock();
		if ($block instanceof Azalea || $block instanceof NetherFungus) {
			// These blocks consume bone meal even when their random growth attempt fails.
			Main::onGrow($block);
		} elseif ($block instanceof GlowLichen && count($block->getFaces()) > 0) {
			Main::onGrow($block);
		} elseif ($block instanceof TallGrass && $block->getSide(Facing::UP)->getTypeId() === BlockTypeIds::AIR) {
			Main::onGrow($block);
		} elseif ($block instanceof Nylium && $block->getSide(Facing::UP)->getTypeId() === BlockTypeIds::AIR) {
			Main::onGrow($block);
		} elseif ($block instanceof Netherrack && $this->canTransformNetherrack($block)) {
			Main::onGrow($block);
		}
	}

	private function canTransformNetherrack(Block $block) : bool {
		if (!$block->getSide(Facing::UP)->isTransparent()) {
			return false;
		}
		$position = $block->getPosition();
		$world = $position->getWorld();
		for ($x = -1; $x <= 1; ++$x) {
			for ($y = -1; $y <= 1; ++$y) {
				for ($z = -1; $z <= 1; ++$z) {
					$type = $world->getBlock($position->add($x, $y, $z))->getTypeId();
					if ($type === BlockTypeIds::CRIMSON_NYLIUM || $type === BlockTypeIds::WARPED_NYLIUM) {
						return true;
					}
				}
			}
		}
		return false;
	}
}
