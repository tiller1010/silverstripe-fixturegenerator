# SilverStripe Fixture Generator

[![Build Status](https://travis-ci.org/camspiers/silverstripe-fixturegenerator.png?branch=master)](https://travis-ci.org/camspiers/silverstripe-fixturegenerator) against 2.2 and 3.0

Allows the generation of SilverStripe unit test fixtures from existing DataObjects either programatically created or from the database.

Creating fixtures files for unit tests is tedious at best, and this library's goal is to alleviate some of the pain.

## Installation (with composer)

```bash
$ composer require camspiers/silverstripe-fixturegenerator:~0.1
```

## Usage

### Example with all relations allowed

```php
use Camspiers\SilverStripe\FixtureGenerator;

$records = //some DataObjectSet

(new FixtureGenerator\Generator(
    new FixtureGenerator\Dumpers\Yaml(
        __DIR__ . '/tests/MyFixture.yml'
    )
))->process($records);
```

### Return YAML for a single DataObject

```php
use Camspiers\SilverStripe\FixtureGenerator\Generator;

$yaml = Generator::generateYaml($dataObject);
```

### Start from selected relations of the initial object

Pass a relation name or array of names as the fourth argument to generate fixtures from those relations without including the initial object. Only those relations are read from the initial object; generation then follows the usual relation rules for the selected records. References back to the initial object are omitted.

```php
$yaml = Generator::generateYaml($page, null, Generator::RELATION_MODE_INCLUDE, ['ContentLayouts']);

// Or, for a set of initial objects:
$generator = new Generator(
    new \Camspiers\SilverStripe\FixtureGenerator\Dumpers\Yaml(),
    null,
    Generator::RELATION_MODE_INCLUDE,
    ['ContentLayouts']
);
$generator->process($pages);
```

### Example with certain relations allowed

```php
use Camspiers\SilverStripe\FixtureGenerator;

$records = //some DataObjectSet

(new FixtureGenerator\Generator(
    new FixtureGenerator\Dumpers\Yaml(
        __DIR__ . '/tests/MyFixture.yml'
    ),
    array(
        'MyDataObject.SomeHasOneRelation',
        'MyDataObject.SomeHasManyRelation'
    )
))->process($records);
```

### Example with certain relations excluded

```php
use Camspiers\SilverStripe\FixtureGenerator;

$records = //some DataObjectSet

(new FixtureGenerator\Generator(
    new FixtureGenerator\Dumpers\Yaml(
        __DIR__ . '/tests/MyFixture.yml'
    ),
    array(
        'MyDataObject.SomeHasOneRelation',
        'MyDataObject.SomeHasManyRelation'
    ),
    FixtureGenerator\Generator::RELATION_MODE_EXCLUDE
))->process($records);
```

## Unit testing

```bash
$ composer install --dev
$ phpunit
```
