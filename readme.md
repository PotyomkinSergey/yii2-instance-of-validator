# Yii2 instance of validator
Install

	composer require potomkin/yii2-instance-of-validator

and use
```
<?php

use Potomkin\Yii2\Validator\InstanceOfValidator;

class MyClass extends Model
{
    public function rules(): array
    {
        return [
            [['attr'], InstanceOfValidator::class, 'className' => Model::class],
        ];
    }
}
