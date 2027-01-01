<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Behavior\Plant;

use NhanAZ\BoneMealEffects\Main;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\math\Facing;
use function gmp_add;
use function gmp_and;
use function gmp_intval;
use function gmp_mul;
use function gmp_xor;

class Bamboo implements Listener {

	/** @priority MONITOR */
	public function onPlayerInteract(PlayerInteractEvent $event) : void {
		$block = $event->getBlock();
		if (Main::isUseBoneMeal($event)) {
			if ($block->getTypeId() === BlockTypeIds::BAMBOO_SAPLING) {
				if ($block->getSide(Facing::UP)->canBeReplaced()) {
					Main::onGrow($block);
					return;
				}
			}
			if ($block->getTypeId() === BlockTypeIds::BAMBOO) {
				if ($this->isCanGrow($block)) {
					Main::onGrow($block);
				}
			}
		}
	}

	private function isCanGrow(Block $block) : bool {
		$position = $block->getPosition();
		$maxHeight = $this->getMaxHeight($position->getFloorX(), $position->getFloorZ());
		$height = 1;
		$top = $block;
		// Stop as soon as the connected column reaches the growth limit.
		while ($height < $maxHeight && ($next = $top->getSide(Facing::UP))->getTypeId() === BlockTypeIds::BAMBOO) {
			$top = $next;
			++$height;
		}
		if ($height >= $maxHeight) {
			return false;
		}
		$bottom = $block;
		while ($height < $maxHeight && ($next = $bottom->getSide(Facing::DOWN))->getTypeId() === BlockTypeIds::BAMBOO) {
			$bottom = $next;
			++$height;
		}
		return $height < $maxHeight && $top->getSide(Facing::UP)->canBeReplaced();
	}

	/**
	 * PM-COPYPASTA (See pocketmine/block/Bamboo.php)
	 */
	private function getOffsetSeed(int $x, int $y, int $z) : int {
		$p1 = gmp_mul($z, 0x6ebfff5);
		$p2 = gmp_mul($x, 0x2fc20f);
		$p3 = $y;

		$xord = gmp_xor(gmp_xor($p1, $p2), $p3);

		$fullResult = gmp_mul(gmp_add(gmp_mul($xord, 0x285b825), 0xb), $xord);
		return gmp_intval(gmp_and($fullResult, 0xffffffff));
	}

	private function getMaxHeight(int $x, int $z) : int {
		return 12 + ($this->getOffsetSeed($x, 0, $z) % 5);
	}
}
