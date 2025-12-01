<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class RegisterForm extends Model
{
    public int $id = 9;
    public string $name = "";
    public string $surname = "";
    public string $patronymic = "";
    public string $email = "";
    public string $phone = "";
    public string $password = "";
    public string $password_repeat = "";
    public string $rules = "";


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['name', 'surname', 'patronymic', 'email', 'phone', 'password'], 'required'],
            [['name', 'surname', 'patronymic', 'email', 'phone', 'password'], 'string', 'max' => 255],
            [['name', 'surname', 'patronymic'], 'match', 'pattern' => '/^[a-zа-яё\-]+$/iu', 'message' => 'обязательное поле кириллические или латинские буквы итире'],
            ['password', 'match', 'pattern' => "/^[a-z\d]+$/i"],
            ['phone', 'match', 'pattern' => "/\+\d{11}/", 'message' => 'обязательное поле в формате + в начале и 11 цифр'],
            ['email', 'email'],
            ['password', 'string', 'max' => 20],
            ['password', 'string', 'min' => 6],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password'],
            ['rules', 'required', 'requiredValue' => 1, 'message' => 'Необходимо дать согласие на обработку персональных данных'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect username or password.');
            }
        }
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'patronymic' => 'Отчество',
            'email' => 'Почта Электронная',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'password_repeat' => 'Повторо пароля',
            'rules' => 'Согласие на обработку персональных данных',
        ];
    }
}
