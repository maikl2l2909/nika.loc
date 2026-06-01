<?php
/**
 * Created by PhpStorm.
 * User: dima
 * Date: 28.03.2020
 * Time: 10:51
 */

namespace common\components\custom;

use yii\grid\DataColumn;

class NumberColumn extends DataColumn
{
    private $_total = 0;

    public function getDataCellValue($model, $key, $index)
    {
        $value = parent::getDataCellValue($model, $key, $index);
        $this->_total += $value;
        return $value;
    }

    protected function renderFooterCellContent()
    {
        return $this->grid->formatter->format($this->_total, $this->format);;
    }

}