# Changelog

## 4.0.1 - 2027-01-01

- Check adjacent grass first when evaluating small flower effects.
- Stop scanning bamboo columns once they reach their growth limit.
- Limit sugar cane column checks to the blocks needed to determine growth eligibility.

## 4.0.0 - 2027-01-01

- Rename CropGrowth to BoneMealEffects, including the plugin namespace and PHAR. Remove the old CropGrowth plugin before installing BoneMealEffects.
- Require PHP 8.4 and target Axolotl-PM 5.53.1 for development and build verification. The declared server API minimum remains 5.9.0.
- Match the Bedrock bone meal level event and check growth conditions for crops, bamboo, vines, dripleaf and supported vegetation.
- Add effects for small and tall flowers. Emit sapling effects on blocked growth attempts.
- Document vanilla behavior, underwater approximations and remaining native server limitations. Add BDS and Axolotl-PM test fixtures and packet observations.

## 3.1.1

- Correct the plugin API minimum to 5.9.0 after checking required block IDs and PHPStan against that API.
- Pin Axolotl-PM and PHPStan in the Composer development lockfile.
- Add Composer validation, PHPStan maximum-level analysis, PHAR build verification and Dependabot updates.
- Refresh the README with compatibility and release evidence guidance.

## 3.1.0

- Previous plugin release with torchflower and pitcher crop support.
