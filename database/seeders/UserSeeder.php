<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Facture;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin=User::create([
          'username'=>'admin',
          // 'email'=>'admin',
          'password'=>Hash::make('test12345')

        ]);
        $admin->attachRole('admin');
        $user=User::create([
          'username'=>'user',
          // 'email'=>'user',
          'password'=>Hash::make('test12345')

        ]);
        $user->attachRole('user');

        $facture=Facture::create([
        ]);
       
        $category1=Category::create(
          [
            'name'=>'ALCON - VISION CARE'
          ]
        );
        $category2=Category::create(
          [
            'name'=>'BAUSCH & LOMB'
          ]
        );
        $category3=Category::create(
          [
            'name'=>'COOPERVISION'
          ]
        );
        $category4=Category::create(
          [
            'name'=>'JOHNSON & JOHNSON'
          ]
        );
        $category5=Category::create(
          [
            'name'=>'MENICON'
          ]
        );
/// product category1
$product11=Product::create(
  [
    'designation'=>'DAILIES AQUA COMFORT PLUS',
    'conditionnement'=>'Boite de 30',
    'prix'=>17.5,
    'category_id'=> $category1->id,
    'reference'=>'p2-S928U',
    
  ]
);
$product12=Product::create(
  [
    'designation'=>'DAILIES TOTAL 1',
    'conditionnement'=>'Boite de 30',
    'prix'=>26,
    'category_id'=> $category1->id,
    'reference'=>'p2-S928k',
    
  ]
);
$product13=Product::create(
  [
    'designation'=>'DAILIES TOTAL 1 MULTIFOCAL',
    'conditionnement'=>'Boite de 30',
    'prix'=>30.2,
    'category_id'=> $category1->id,
    'reference'=>'p2-S928h',
    
  ]
);
/// end product category1

// product category2
$product21=Product::create(
  [
    'designation'=>'ULTRA ONE DAY',
    'conditionnement'=>'Boite de 30',
    'prix'=>25,
    'category_id'=> $category2->id,
    'reference'=>'p2-S928d',
    
  ]
);
$product23=Product::create(
  [
    'designation'=>'BIOTRUE ONE DAY pour Presbytes',
    'conditionnement'=>'Boite de 30',
    'prix'=>25,
    'category_id'=> $category2->id,
    'reference'=>'p2-S928n',
  ]
);
$product22=Product::create(
  [
    'designation'=>'BIOTRUE ONE DAY',
    'conditionnement'=>'Boite de 30',
    'prix'=>18.5,
    'category_id'=> $category2->id,
    'reference'=>'p2-S928j',
    
  ]
);
//  end product category2
/// product category3
$product31=Product::create(
  [
    'designation'=>'MY DAY',
    'conditionnement'=>'Boite de 30',
    'prix'=>21,
    'category_id'=> $category3->id,
    'reference'=>'p2-S928z',
    
  ]
);
$product32=Product::create(
  [
    'designation'=>'MY DAY TORIC',
    'conditionnement'=>'Boite de 30',
    'prix'=>24.7,
    'category_id'=> $category3->id,
    'reference'=>'p2-S928w',
  ]
);
$product33=Product::create(
  [
    'designation'=>'MY DAY MULTIFOCAL',
    'conditionnement'=>'Boite de 30',
    'prix'=>29.9,
    'category_id'=> $category3->id,
    'reference'=>'p2-S928l',
    
  ]
);
/// end product category3



    }
}
