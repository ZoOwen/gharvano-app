<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TextileSeeder extends Seeder
{
    public function run(): void
    {

        DB::table('materials')->insert([
            ['code'=>'MAT001','name'=>'Benang Katun','category'=>'Benang','price'=>20000,'stock'=>20,'minimum_stock'=>5,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['code'=>'MAT002','name'=>'Benang Satin','category'=>'Benang','price'=>22000,'stock'=>20,'minimum_stock'=>5,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['code'=>'MAT003','name'=>'Benang Rayon','category'=>'Benang','price'=>24000,'stock'=>20,'minimum_stock'=>5,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['code'=>'MAT004','name'=>'Benang Denim','category'=>'Benang','price'=>26000,'stock'=>20,'minimum_stock'=>5,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['code'=>'MAT005','name'=>'Benang Poly','category'=>'Benang','price'=>18000,'stock'=>20,'minimum_stock'=>5,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
        ]);


        DB::table('products')->insert([
            ['code'=>'PRD001','name'=>'Kain Katun Hitam','type'=>'kain','color'=>'hitam','pattern'=>'plain','gsm'=>120,'width'=>150,'cost'=>30000,'price'=>45000,'uom'=>'m','active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['code'=>'PRD002','name'=>'Kain Satin Merah','type'=>'kain','color'=>'merah','pattern'=>'plain','gsm'=>130,'width'=>150,'cost'=>35000,'price'=>50000,'uom'=>'m','active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['code'=>'PRD003','name'=>'Kain Rayon Biru','type'=>'kain','color'=>'biru','pattern'=>'batik','gsm'=>140,'width'=>145,'cost'=>33000,'price'=>52000,'uom'=>'m','active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['code'=>'PRD004','name'=>'Kain Denim','type'=>'kain','color'=>'navy','pattern'=>'plain','gsm'=>180,'width'=>150,'cost'=>40000,'price'=>65000,'uom'=>'m','active'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['code'=>'PRD005','name'=>'Kain Poly Abu','type'=>'kain','color'=>'abu','pattern'=>'plain','gsm'=>110,'width'=>150,'cost'=>25000,'price'=>40000,'uom'=>'m','active'=>1,'created_at'=>now(),'updated_at'=>now()],
        ]);


        DB::table('work_orders')->insert([
            ['code'=>'WO001','product_id'=>1,'target_qty'=>100,'uom'=>'m','start_date'=>now(),'end_date'=>now(),'status'=>'pending','notes'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['code'=>'WO002','product_id'=>2,'target_qty'=>120,'uom'=>'m','start_date'=>now(),'end_date'=>now(),'status'=>'in_progress','notes'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['code'=>'WO003','product_id'=>3,'target_qty'=>80,'uom'=>'m','start_date'=>now(),'end_date'=>now(),'status'=>'completed','notes'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['code'=>'WO004','product_id'=>4,'target_qty'=>60,'uom'=>'m','start_date'=>now(),'end_date'=>now(),'status'=>'pending','notes'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['code'=>'WO005','product_id'=>5,'target_qty'=>75,'uom'=>'m','start_date'=>now(),'end_date'=>now(),'status'=>'cancelled','notes'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);


        DB::table('boms')->insert([
            ['product_id'=>1,'material_id'=>1,'qty'=>1.5,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>2,'material_id'=>2,'qty'=>1.2,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>3,'material_id'=>3,'qty'=>1.4,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>4,'material_id'=>4,'qty'=>2.0,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>5,'material_id'=>5,'qty'=>1.1,'uom'=>'kg','created_at'=>now(),'updated_at'=>now()],
        ]);


        DB::table('material_usages')->insert([
            ['work_order_id'=>1,'material_id'=>1,'qty'=>1.4,'uom'=>'kg','loss_qty'=>0.1,'created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>2,'material_id'=>2,'qty'=>1.1,'uom'=>'kg','loss_qty'=>0.1,'created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>3,'material_id'=>3,'qty'=>1.3,'uom'=>'kg','loss_qty'=>0.1,'created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>4,'material_id'=>4,'qty'=>1.8,'uom'=>'kg','loss_qty'=>0.2,'created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>5,'material_id'=>5,'qty'=>1.0,'uom'=>'kg','loss_qty'=>0.1,'created_at'=>now(),'updated_at'=>now()],
        ]);


        DB::table('production_outputs')->insert([
            ['work_order_id'=>1,'qty_good'=>90,'qty_reject'=>10,'uom'=>'m','created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>2,'qty_good'=>110,'qty_reject'=>10,'uom'=>'m','created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>3,'qty_good'=>70,'qty_reject'=>10,'uom'=>'m','created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>4,'qty_good'=>55,'qty_reject'=>5,'uom'=>'m','created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>5,'qty_good'=>65,'qty_reject'=>10,'uom'=>'m','created_at'=>now(),'updated_at'=>now()],
        ]);


        DB::table('qcs')->insert([
            ['work_order_id'=>1,'product_id'=>1,'type'=>'inline','status'=>'ok','qty'=>90,'defect_type'=>null,'notes'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>2,'product_id'=>2,'type'=>'inline','status'=>'reject','qty'=>110,'defect_type'=>null,'notes'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>3,'product_id'=>3,'type'=>'final','status'=>'ok','qty'=>10,'defect_type'=>'warna','notes'=>'warna tidak cocok','created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>4,'product_id'=>4,'type'=>'final','status'=>'ok','qty'=>55,'defect_type'=>null,'notes'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['work_order_id'=>5,'product_id'=>5,'type'=>'inline','status'=>'reject','qty'=>65,'defect_type'=>null,'notes'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);


        DB::table('stocks')->insert([
            ['stockable_type'=>'material','stockable_id'=>1,'qty'=>100,'uom'=>'kg','location'=>'Gudang A','created_at'=>now(),'updated_at'=>now()],
            ['stockable_type'=>'material','stockable_id'=>2,'qty'=>120,'uom'=>'kg','location'=>'Gudang A','created_at'=>now(),'updated_at'=>now()],
            ['stockable_type'=>'product','stockable_id'=>1,'qty'=>50,'uom'=>'m','location'=>'Gudang B','created_at'=>now(),'updated_at'=>now()],
            ['stockable_type'=>'product','stockable_id'=>2,'qty'=>40,'uom'=>'m','location'=>'Gudang B','created_at'=>now(),'updated_at'=>now()],
            ['stockable_type'=>'product','stockable_id'=>3,'qty'=>30,'uom'=>'m','location'=>'Gudang C','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
