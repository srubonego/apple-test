<?php
namespace app\models;

use yii\base\UserException;
use yii\db\ActiveRecord;

class Apples extends ActiveRecord
{
    const APPLE_COLORS = ['green','red','yellow','rainbow'];
    const TIME_OF_RUINED = 5*60;

    public function __construct($config = []) {
        if ($this->isNewRecord) {
            $this->color = self::APPLE_COLORS[array_rand(self::APPLE_COLORS)];
            $this->hitpoints = 100;
            $this->status = 'tree';
            $this->created_at = time() - mt_rand(1, 60*60);
            $this->dropped_at = null;
        }

        parent::__construct($config);
    }

    public function chekRuined(){
        if (time() - $this->dropped_at > self::TIME_OF_RUINED) {
            $this->status = 'ruined';
            $this->save();
        }
        return $this->status == 'ruined';
    }

    public function eat(int $bite){
        if ($this->status == 'tree') {
            throw new UserException("Нельзя скушать на дереве.");
        }

        if ($this->status == 'eaten') {
            throw new UserException("Даже огрызка не осталось.");
        }

        if ($this->chekRuined()) {
            throw new UserException("Не кушайте эту гадость.");
            return false;
        }

        if ($this->hitpoints >= $bite){
            $this->hitpoints = $this->hitpoints - $bite;
            if ($this->hitpoints == 0) {
                $this->status = 'eaten';
            }
            $this->save();
            return true;
        }
        throw new UserException("Нельзя скушать больше чем есть.");
        return false;
    }

    public function fallToGround(){
        if ($this->status == 'tree') {
            $this->status = 'ground';
            $this->dropped_at = time();
            $this->save();
            return true;
        }
        throw new UserException("Яблоко не на дереве");
        return false;
    }

}