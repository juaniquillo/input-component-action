<?php

declare(strict_types=1);

namespace Juaniquillo\InputComponentAction\Groups;

use Closure;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;
use Juaniquillo\CrudAssistant\Contracts\InputInterface;
use Juaniquillo\InputComponentAction\Contracts\ComponentBag;
use Juaniquillo\InputComponentAction\Contracts\ErrorManager;
use Juaniquillo\InputComponentAction\Contracts\InputComponentRecipeInterface;
use Juaniquillo\InputComponentAction\Contracts\ThemeBag;
use Juaniquillo\InputComponentAction\Contracts\ValueManager;
use Juaniquillo\InputComponentAction\Resolvers\InputEligibility;

final readonly class GroupContext
{
    public function __construct(
        public InputInterface $input,
        public InputComponentRecipeInterface $recipe,
        public InputEligibility $eligibility,
        public ThemeManager $themeManager,
        public string|Closure|null $defaultThemeManager,
        public ComponentBag $defaultComponentBag,
        public string|Closure $defaultInputGroup,
        public ValueManager $values,
        public ErrorManager $errors,
        public ?ThemeBag $defaultThemeBag = null,
        public ?InputInterface $parent = null,
    ) {}
}
