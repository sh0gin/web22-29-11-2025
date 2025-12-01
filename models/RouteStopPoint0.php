<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "route_stop_point0".
 *
 * @property int $id
 * @property string|null $time_in
 * @property string|null $time_out
 * @property int|null $time_stop
 * @property int $region_id
 * @property int $direction_id
 * @property int $stop_point_id
 *
 * @property Direction $direction
 * @property Region $region
 * @property StopPoint $stopPoint
 */
class RouteStopPoint0 extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'route_stop_point0';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['time_in', 'time_out', 'time_stop'], 'default', 'value' => null],
            [['time_in', 'time_out'], 'safe'],
            [['time_stop', 'region_id', 'direction_id', 'stop_point_id'], 'integer'],
            [['region_id', 'direction_id', 'stop_point_id'], 'required'],
            [['direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => Direction::class, 'targetAttribute' => ['direction_id' => 'id']],
            [['region_id'], 'exist', 'skipOnError' => true, 'targetClass' => Region::class, 'targetAttribute' => ['region_id' => 'id']],
            [['stop_point_id'], 'exist', 'skipOnError' => true, 'targetClass' => StopPoint::class, 'targetAttribute' => ['stop_point_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'time_in' => 'Time In',
            'time_out' => 'Time Out',
            'time_stop' => 'Time Stop',
            'region_id' => 'Region ID',
            'direction_id' => 'Direction ID',
            'stop_point_id' => 'Stop Point ID',
        ];
    }

    /**
     * Gets query for [[Direction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDirection()
    {
        return $this->hasOne(Direction::class, ['id' => 'direction_id']);
    }

    /**
     * Gets query for [[Region]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegion()
    {
        return $this->hasOne(Region::class, ['id' => 'region_id']);
    }

    /**
     * Gets query for [[StopPoint]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStopPoint()
    {
        return $this->hasOne(StopPoint::class, ['id' => 'stop_point_id']);
    }

}
