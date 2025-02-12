<?php

namespace BenManu\LeafletField\Test;

use BenManu\LeafletField\LeafletField;
use BenManu\LeafletField\Test\Fixture\RequirementExtension;
use SilverStripe\Dev\SapphireTest;
use SilverStripe\ORM\DataObject;
use SilverStripe\View\Requirements;
use SilverStripe\View\Requirements_Backend;

class RequirementsHookTest extends SapphireTest
{
    protected static $required_extensions = [
        LeafletField::class => [RequirementExtension::class]
    ];

    public function testRequirementsHook()
    {
        $backend = $this->createMock(Requirements_Backend::class);
        $backend->expects($this->once())->method('javascript')->with('testscript.js');
        $backend->expects($this->exactly(3))->method('css');
        Requirements::set_backend($backend);
        $fakeDataObject = $this->createStub(DataObject::class);
        $leafletField = new LeafletField('ok', 'sure', $fakeDataObject);
        $leafletField->Field();
    }
}
