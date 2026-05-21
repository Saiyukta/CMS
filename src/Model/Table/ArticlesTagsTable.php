<?php

namespace App\Model\Table;

use Cake\ORM\Table;

class ArticlesTagsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('articles_tags');

        $this->belongsTo('Articles');
        $this->belongsTo('Tags');
    }
}
