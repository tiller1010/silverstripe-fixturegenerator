<?php

use SilverStripe\ORM\DataObject;

class TestInitialRelatedDataObject extends DataObject
{
    private static $db = ['Test' => 'Varchar'];

    public function getTitle()
    {
        return $this->Test;
    }

    public function hasOne()
    {
        return ['Page' => TestInitialPropertyDataObject::class];
    }

    public function Page()
    {
        return new TestInitialPropertyDataObject(['ID' => 1, 'ClassName' => TestInitialPropertyDataObject::class, 'Test' => 'Page']);
    }
}
