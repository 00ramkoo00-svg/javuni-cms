<?php

use Illuminate\Auth\UserTrait;
use Illuminate\Auth\UserInterface;
use Illuminate\Auth\Reminders\RemindableTrait;
use Illuminate\Auth\Reminders\RemindableInterface;

class User extends Eloquent implements UserInterface, RemindableInterface {

	use UserTrait, RemindableTrait;

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'users';

	/**
	 * The attributes excluded from the model's JSON form.
	 *
	 * @var array
	 */
	protected $hidden = array('password', 'remember_token');

	public static $valid = [
		'username'		=>	'required',
		'email'			=>	'required|email'
	];

	public static $password = [
		'password'				=>	'required|min:8|max:128|confirmed',
		'password_confirmation'	=>	'required|min:8|max:128'
	];

	public static $image = [
        'file'    =>    'mimes:jpeg,gif,png'
	];

	public static $messages = [
		'username.required'					=>	'نام کاربری الزامی است.',
		'email.required'					=>	'ایمیل الزامی است.',
		'email.email'						=>	'ایمیل را به درستی وارد کنید',
		'password.required'					=>	'رمز عبور الزامی است.',
		'password.min'						=>	'رمز عبور باید حداقل 8 کارکتر باشد.',
		'password.max'						=>	'رمز عبور نمی تواند بیشتر از 128 کارکتر باشد.',
		'password.confirmed'				=>	'تکرار رمز عبور به درستی وارد نشده است.',
		'password_confirmation.required'	=>	'تکرار رمز عبور الزامی است.',
		'password_confirmation.min'			=>	'تکرار رمز عبور باید حداقل 8 کارکتر باشد.',
		'password_confirmation.max'			=>	'تکرار رمز عبور نمی تواند بیشتر از 128 کارکتر باشد.',
    	'file.mimes'						=>	'فایل انتخابی مجاز به آپلود نیست.',
	];
}
