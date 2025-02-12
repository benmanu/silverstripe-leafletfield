<?php

namespace BenManu\LeafletField\Test\Fixture;

use SilverStripe\Core\Extension;
use SilverStripe\Dev\TestOnly;

class RequirementExtension extends Extension implements TestOnly
{
    public function updateRequirements(&$requirements)
    {
        $requirements['javascript'] = ['testscript.js'];
    }
}
