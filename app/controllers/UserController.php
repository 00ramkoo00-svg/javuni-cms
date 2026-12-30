<?php

class UserController extends BaseController {

	public function Login()
	{
		return View::make('admin.login');
	}
	public function LoginHandle()
	{
		if (Auth::attempt(array('username'=>Input::get('username'), 'password'=>Input::get('password')))) 
		{
    		return Redirect::to('/admin-panel');
		} 
		else 
		{
    		return Redirect::to('/login')
        			->with('message', 'نام کاربری یا رمز عبور اشتباه است.');
		}
	}
	public function Logout()
	{
     	Auth::logout();
     	return Redirect::to('/login')->with('message','شما خارج شدید.');
	}
	public function Administrator()
	{
		$user = Auth::user();
		return View::make('admin.administrator',['user'=>$user]);
	}
	public function AdministratorHandle()
	{
	    $validator = Validator::make(Input::all() ,User::$valid ,User::$messages);
	    if ($validator->passes()) 
	    {
			$user = Auth::user();
			$user->username = Input::get('username');
			$user->email = Input::get('email');
			$user->save();
			return Redirect::back()->with('message','تغییرات ذخیره شد.');
		}
	    else
	    {
        	return Redirect::back()->withErrors($validator)->withInput();
	    }
	}
	public function Changepass()
	{
		$user = Auth::user();
		return View::make('admin.change_password',['user'=>$user]);
	}
	public function ChangepassHandle()
	{
		$user = Auth::user();
		if (Hash::check(Input::get('old'), $user->password))
		{
		    $validator = Validator::make(Input::all() ,User::$password ,User::$messages);
		    if ($validator->passes()) 
		    {
				$user->password = Hash::make(Input::get('password'));
				$user->save();
				return Redirect::back()->with('message','تغییرات ذخیره شد.');
			}
		    else
		    {
	        	return Redirect::back()->withErrors($validator)->withInput();
		    }
		}
		else
		{
			return Redirect::back()->with('message','رمز عبور قبلی به درستی وارد نشده است.');
		}
	}

}