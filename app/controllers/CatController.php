<?php

class CatController extends BaseController {

	public function Cats()
	{
		$cats = Cat::orderBy('created_at','desc')->get();
		return View::make('admin.cats',['cats'=>$cats]);
	}
	public function CatsHandle()
	{
		$cat = new Cat();
		$cat->name = Input::get('name');
		$cat->description = Input::get('description');
		$cat->index = Input::get('index');
		$cat->sort = Input::get('sort');
		$cat->save();
		return Redirect::back()->with('message','دسته جدید افزوده شد.');
	}
	public function EditCats($id)
	{
		$cat = Cat::find($id);
		$cat->name = Input::get('name');
		$cat->description = Input::get('description');
		$cat->index = Input::get('index');
		$cat->sort = Input::get('sort');
		$cat->save();
		return Redirect::back()->with('message','تغییرات ذخیره شد.');
	}
	public function DeleteCats($id)
	{
		if($id != 1)
		{
			$category = Cat::find($id);
			if (!$category)
			{
				return Redirect::back()->with('message','دسته مورد نظر پیدا نشد.');
			}

			$posts = Post::where('cat',$id)->get();
			Pcat::where('cat_id',$id)->delete();
			foreach($posts as $post)
			{
				$post->cat = 1;
				$post->save();

				$relation = Pcat::where('post_id',$post->id)->where('cat_id',1)->first();
				if (!$relation)
				{
					$relation = new Pcat();
					$relation->cat_id = 1;
					$relation->post_id = $post->id;
					$relation->save();
				}
			}
			$category->delete();
			return Redirect::back()->with('message','دسته مورد نظر حذف شد.');
		}
		else
		{
			return Redirect::back()->with('message','این دسته را نمی توانید حذف کنید.');
		}
	}

}