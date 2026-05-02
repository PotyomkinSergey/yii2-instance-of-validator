<?php
declare(strict_types=1);

namespace Potomkin\Yii2\Validator;

use yii\validators\Validator;

class InstanceOfValidator extends Validator
{
    public string $className;

    public function validateAttribute($model, $attribute): void
    {
        $value = $model->$attribute;

        if (!$value instanceof $this->className) {
            $model->addError($attribute, "Attribute {$attribute} must be instance of {$this->className}.");
        }
    }
}
