<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Behavior\Plant;

use NhanAZ\BoneMealEffects\Main;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\DoublePitcherCrop;
use pocketmine\block\PitcherCrop;
use pocketmine\block\utils\Ageable;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\math\Facing;

class General implements Listener {

	/** @priority MONITOR */
	public function onPlayerInteract(PlayerInteractEvent $event) : void {
		$block = $event->getBlock();
		if (Main::isUseBoneMeal($event)) {
			$generalCropTypeIds = [
				BlockTypeIds::BEETROOTS,
				BlockTypeIds::CARROTS,
				BlockTypeIds::COCOA_POD,
				BlockTypeIds::MELON_STEM,
				BlockTypeIds::POTATOES,
				BlockTypeIds::PUMPKIN_STEM,
				BlockTypeIds::SUGARCANE,
				BlockTypeIds::SWEET_BERRY_BUSH,
				BlockTypeIds::TWISTING_VINES,
				BlockTypeIds::WEEPING_VINES,
				BlockTypeIds::WHEAT,
				BlockTypeIds::BIG_DRIPLEAF_HEAD,
				BlockTypeIds::BIG_DRIPLEAF_STEM,
				BlockTypeIds::SMALL_DRIPLEAF,
				BlockTypeIds::PINK_PETALS,
				BlockTypeIds::TORCHFLOWER_CROP,
				BlockTypeIds::PITCHER_CROP,
				BlockTypeIds::DOUBLE_PITCHER_CROP
			];
			foreach ($generalCropTypeIds as $cropTypeId) {
				if ($block->getTypeId() === $cropTypeId && $this->canApply($block)) {
					Main::onGrow($block);
					break;
				}
			}
		}
	}

	private function canApply(Block $block) : bool {
		if ($block->getTypeId() === BlockTypeIds::SUGARCANE) {
			while ($block->getSide(Facing::DOWN)->hasSameTypeId($block)) {
				$block = $block->getSide(Facing::DOWN);
			}
			$first = $block->getSide(Facing::UP);
			return $first->getTypeId() === BlockTypeIds::AIR ||
				($first->hasSameTypeId($block) && $first->getSide(Facing::UP)->getTypeId() === BlockTypeIds::AIR);
		}
		if ($block instanceof PitcherCrop) {
			return $block->getAge() < $block->getMaxAge() || $block->getSide(Facing::UP)->getTypeId() === BlockTypeIds::AIR;
		}
		if ($block instanceof DoublePitcherCrop) {
			return $block->getAge() < $block->getMaxAge();
		}
		if ($block instanceof Ageable && in_array($block->getTypeId(), [
			BlockTypeIds::BEETROOTS, BlockTypeIds::CARROTS, BlockTypeIds::COCOA_POD,
			BlockTypeIds::MELON_STEM, BlockTypeIds::POTATOES, BlockTypeIds::PUMPKIN_STEM,
			BlockTypeIds::SWEET_BERRY_BUSH, BlockTypeIds::WHEAT
		], true)) {
			return $block->getAge() < $block->getMaxAge();
		}
		return true;
	}
}
