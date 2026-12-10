<?php

declare(strict_types = 1);

namespace Fusio\Model\Backend;

use PSX\Schema\Attribute\Description;
/**
 * @extends \PSX\Record\Record<mixed>
 */
#[Description('Contains either a TypeSchema specification i.e. {"definitions": {"Todo": {"type": "struct", "properties": {...}}}, "root": "Todo"} or a list of types i.e. {"types": [{"name": "Todo", "type": "object", "properties": [{"name": "title", "type": "string"}]}], "root": 0} which is converted into a TypeSchema')]
class SchemaSource extends \PSX\Record\Record
{
}

