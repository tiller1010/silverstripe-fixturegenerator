<?php

use SilverStripe\Model\List\ArrayList;
use SilverStripe\ORM\DataObject;

class TestInitialPropertyDataObject extends DataObject
{
    private static $db = ['Test' => 'Varchar'];

    public function getTitle()
    {
        return $this->Test;
    }

    public function manyMany()
    {
        return [
            'ContentLayouts' => TestInitialRelatedDataObject::class,
            'OtherLayouts' => TestInitialRelatedDataObject::class,
        ];
    }

    public function ContentLayouts()
    {
        return new ArrayList([
            new TestInitialRelatedDataObject(['ID' => 2, 'ClassName' => TestInitialRelatedDataObject::class, 'Test' => 'Selected']),
        ]);
    }

    public function OtherLayouts()
    {
        return new ArrayList([
            new TestInitialRelatedDataObject(['ID' => 3, 'ClassName' => TestInitialRelatedDataObject::class, 'Test' => 'Unselected']),
        ]);
    }
}
