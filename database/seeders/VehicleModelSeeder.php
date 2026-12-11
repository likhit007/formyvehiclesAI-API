<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\VehicleModel;
use App\Models\VehicleType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleModelSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modelsByBrand = [
            'Maruthi Suzuki' => [
                ['name' => 'Swift', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://i.pinimg.com/736x/70/8f/f8/708ff800aa0630f2f0577299fc23403a.jpg'],
                ['name' => 'Swift VXI Hatchback', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://mc.bajajfinserv.in/media/catalog/product/v/x/vxiamtpearlarcticwhite_base11.jpg'],
                ['name' => 'Baleno', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Maruti/Baleno/12257/1788773345169/Arctic-White_d1d2d4.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Dzire', 'vehicle_type' => 'Car', 'vehicle_category' => 'Sedan', 'image_url' => 'https://i.pinimg.com/1200x/0e/0d/a2/0e0da2818b70f0eed5f478bd4a893b13.jpg'],
                ['name' => 'Brezza', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://ackodrive-prod.ackoassets.com/image/maruti-suzuki/brezza/pearl-arctic-white/default/Transparent.png'],
                ['name' => 'Ertiga', 'vehicle_type' => 'Car', 'vehicle_category' => 'MUV', 'image_url' => 'https://i.pinimg.com/564x/ae/ac/cb/aeaccb280abfd5f4029fc2b48dc9dc73.jpg'],
                ['name' => 'Wagon R', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Maruti/Wagon-R/8835/1646030706414/224_SOLID-WHITE_b0b1b5.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Grand Vitara', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Maruti/Grand-Vitara/10508/1778742294300/Arctic-White_969593.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Alto K10', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Maruti/Alto-K10/9267/1660819906823/221_solid-white_ffffff.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Fronx', 'vehicle_type' => 'Car', 'vehicle_category' => 'Crossover', 'image_url' => 'https://imgd.aeplcdn.com/370x208/n/j3ef60b_1637315.jpg?q=80'],
            ],
            'Maruti Suzuki' => [
                ['name' => 'Swift', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://i.pinimg.com/736x/70/8f/f8/708ff800aa0630f2f0577299fc23403a.jpg'],
                ['name' => 'Swift VXI Hatchback', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://mc.bajajfinserv.in/media/catalog/product/v/x/vxiamtpearlarcticwhite_base11.jpg'],
                ['name' => 'Baleno', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Maruti/Baleno/12257/1788773345169/Arctic-White_d1d2d4.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Dzire', 'vehicle_type' => 'Car', 'vehicle_category' => 'Sedan', 'image_url' => 'https://i.pinimg.com/1200x/0e/0d/a2/0e0da2818b70f0eed5f478bd4a893b13.jpg'],
                ['name' => 'Brezza', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://ackodrive-prod.ackoassets.com/image/maruti-suzuki/brezza/pearl-arctic-white/default/Transparent.png'],
                ['name' => 'Ertiga', 'vehicle_type' => 'Car', 'vehicle_category' => 'MUV', 'image_url' => 'https://i.pinimg.com/564x/ae/ac/cb/aeaccb280abfd5f4029fc2b48dc9dc73.jpg'],
                ['name' => 'Wagon R', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Maruti/Wagon-R/8835/1646030706414/224_SOLID-WHITE_b0b1b5.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Grand Vitara', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Maruti/Grand-Vitara/10508/1778742294300/Arctic-White_969593.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Alto K10', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Maruti/Alto-K10/9267/1660819906823/221_solid-white_ffffff.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Fronx', 'vehicle_type' => 'Car', 'vehicle_category' => 'Crossover', 'image_url' => 'https://imgd.aeplcdn.com/370x208/n/j3ef60b_1637315.jpg?q=80'],
            ],
            'Hero Honda' => [
                ['name' => 'GLAMOUR 125 Fi', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/cw/ec/50100/glamour-right-side-view-5.png?isig=0'],
                ['name' => 'Splendor Plus', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://i.pinimg.com/236x/a3/e2/08/a3e2081604193acf15271d2d9ae5eb5b.jpg'],
                ['name' => 'Passion Pro', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://imgd.aeplcdn.com/1280x720/n/bw/models/colors/hero-passion-pro-i3s-mystic-white-1511884955737.jpg?20190103151915&q=100'],
                ['name' => 'CBZ Xtreme', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://elegantautoretail.com/cdn/shop/collections/CBZ-X-Treme-480x321_56c78585-ccb8-4362-9c75-a3c73c82e8ae.jpg?v=1667377119'],
                ['name' => 'Hunk', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://i.pinimg.com/736x/15/1a/af/151aaf16e8683882a0b45eb254d48593.jpg'],
                ['name' => 'Karizma R', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://cdn.shopify.com/s/files/1/1888/4399/files/Karizma-R-480x248.jpg?16130160523038188861'],
                ['name' => 'Pleasure', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://www.bikewale.com/bw/models/hero-pleasure.jpg?20190103151915'],
            ],
            'Hero MotoCorp' => [
                ['name' => 'Splendor Plus', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://asset.autocarindia.com/static/models/colors/20260416_074252_b7fc8533.png?w=728&q=75&fm=auto'],
                ['name' => 'HF Deluxe', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/zvedvhb_1889225.jpg'],
                ['name' => 'Glamour XTEC', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.heromotocorp.com/en-in/products/motorcycles/media_1e86398f753989a2a47083b486498da57fd473b0b.png?width=750&format=png&optimize=medium'],
                ['name' => 'Passion Plus', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.heromotocorp.com/content/dam/hero-commerce/in/en/products/executive/passion-plus/HPPLBIRSCFIBHG/360/1.png'],
                ['name' => 'Xpulse 200 4V', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.heromotocorp.com/content/dam/hero-commerce/in/en/products/performance/xpulse-200-4v/HXPLGDDSSFINBW/360/1.png'],
                ['name' => 'Xtreme 160R', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/cw/ec/127127/xtreme-right-side-view-5.png?isig=0'],
                ['name' => 'Destini 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://m.media-amazon.com/images/I/61agMR857NL._AC_UF1000,1000_QL80_.jpg'],
            ],
            'Hyundai' => [
                ['name' => 'Creta', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Hyundai/Creta/11439/1777531540562/Atlas-White_d8dfe5.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Venue', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Hyundai/Venue/12694/1762319291173/Atlas-White_9e9e9e.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'i20', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://www.carandbike.com/_next/image?url=https%3A%2F%2Fimages.carandbike.com%2Fcar-images%2Fcolors%2Fhyundai%2Felite-i20%2Fhyundai-elite-i20-polar-white.png%3Fv%3D1604909705&w=1920&q=75'],
                ['name' => 'Verna', 'vehicle_type' => 'Car', 'vehicle_category' => 'Sedan', 'image_url' => 'https://i.pinimg.com/736x/95/8e/16/958e16fd074a661dc4e2876da3ec8477.jpg'],
                ['name' => 'Grand i10 Nios', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://imgd.aeplcdn.com/664x374/n/kl6vp0b_1638889.jpg?q=80'],
                ['name' => 'Exter', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://www.hyundai.com/content/dam/hyundai/in/en/data/find-a-car/Exter/booking-open/atlas-white.png'],
                ['name' => 'Alcazar', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://ackodrive-prod.ackoassets.com/image/hyundai/alcazar-2023-2024/atlas-white/default/Transparent.png'],
                ['name' => 'Tucson', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://dmassets.hyundai.com/is/image/hyundaiautoever/TUCSON_PHEV_N_Line_Without_Two_Tone_Three_Quarter_View'],
            ],
            'Tata' => [
                ['name' => 'Nexon', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://imgd.aeplcdn.com/664x374/n/78jso8b_1933932.jpg?q=80'],
                ['name' => 'Punch', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Tata/Punch/13243/1779787181821/Pristine-White_fbfbfb.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Harrier', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Tata/Harrier/12822/1773399746131/Pristine-White_eeeef0.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Safari', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://img.gaadicdn.com/images/car-images/large/Tata/Safari/9485/1760335598275/FROST-WHITE_aeafb4.jpg'],
                ['name' => 'Tiago', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Tata/Tiago/13597/1779956096576/Pristine-White_e9e9ea.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Tigor', 'vehicle_type' => 'Car', 'vehicle_category' => 'Sedan', 'image_url' => 'https://ackodrive-prod.ackoassets.com/image/tata/tigor-2020-2025/opal-white/images_cdn/small/Transparent.webp'],
                ['name' => 'Altroz', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Tata/Altroz/12611/1785321090964/Pristine-White-with-Dual-Tone_d1d1d1.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Curvv', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://www.gokulammotors.com/assets/img/modelnew/curvv/model-color/FlameRed-0-5.png'],
            ],
            'Toyota' => [
                ['name' => 'Innova Crysta', 'vehicle_type' => 'Car', 'vehicle_category' => 'MUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Toyota/Innova-Crysta/9612/1780562886859/SUPER-WHITE_f0eeef.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Innova Hycross', 'vehicle_type' => 'Car', 'vehicle_category' => 'MUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Toyota/Innova-Hycross/14182/1795614120344/Super-White_aaabaf.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Fortuner', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://i.pinimg.com/736x/1b/c5/a2/1bc5a2d3f973eac4b082509f32c525b3.jpg'],
                ['name' => 'Glanza', 'vehicle_type' => 'Car', 'vehicle_category' => 'Hatchback', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Toyota/Glanza/14023/1791973631515/CAF%C3%89-WHITE_b7b7b7.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Urban Cruiser Hyryder', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://imgd.aeplcdn.com/1056x594/n/4m3vcva_1596598.jpg?q=80'],
                ['name' => 'Hilux', 'vehicle_type' => 'Car', 'vehicle_category' => 'Pickup', 'image_url' => 'https://imgd.aeplcdn.com/664x374/n/43jrgkb_1978872.jpg?q=80'],
                ['name' => 'Camry', 'vehicle_type' => 'Car', 'vehicle_category' => 'Sedan', 'image_url' => 'https://as1.ftcdn.net/jpg/10/81/85/42/1000_F_1081854263_fMAV37uiwByWeG1N4tCavXhPTgsJaWHC.jpg'],
            ],
            'Mahindra' => [
                ['name' => 'Thar', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://i.pinimg.com/736x/1f/42/8e/1f428ed25b47ee592594642f90984df0.jpg'],
                ['name' => 'Scorpio-N', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Mahindra/Scorpio-N/13746/1785924987591/EVEREST-WHITE_d1d3d5.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Scorpio Classic', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://auto.mahindra.com/on/demandware.static/-/Sites-mahindra-product-catalog/default/dw224ea0b6/images/SCRC/hires/S11_EverestWhite_1366x443.png'],
                ['name' => 'XUV700', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://i.pinimg.com/736x/bf/0c/c8/bf0cc895349c5f97ca5649fb3637543a.jpg'],
                ['name' => 'XUV 3XO', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Mahindra/XUV-3XO/10184/1714405352406/227_Everest-White_e7e5e5.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Bolero', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://i.pinimg.com/736x/14/a4/55/14a455e40db5008f91a861431beb5563.jpg'],
                ['name' => 'Bolero Neo', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://cdn-s3.autocarindia.com/legacy/cdni/mmv_images/colors/20251007112055_Mahindra_Bolero_Neo_Diamond_Whiteee.jpg?w=728&q=75&fm=auto'],
            ],
            'Honda' => [
                ['name' => 'City', 'vehicle_type' => 'Car', 'vehicle_category' => 'Sedan', 'image_url' => 'https://i.pinimg.com/736x/4f/58/8d/4f588d851ddb910f12f442b01d1a9069.jpg'],
                ['name' => 'Amaze', 'vehicle_type' => 'Car', 'vehicle_category' => 'Sedan', 'image_url' => 'https://www.hondacarindia.com/_next/image?url=https%3A%2F%2Fwww.hondacarindia.com%2Fweb-data%2Fmodels%2F2024%2FnewAmaze%2Fexterior360Desktop%2FAMAZE_EXT_360_PEARL_WHITE_V-3__00009_chooseCar.png&w=3840&q=75'],
                ['name' => 'Elevate', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Honda/Elevate/13931/1791305863964/Platinum-White-Pearlwith-Crystal-Black-Pearl-Roof_b4b8c3.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Activa 6G', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://mc.bajajfinserv.in/media/catalog/product/h/o/hondaactiva6gpremiumeditiondeluxepearlpreciouswhite_base_2_2.jpeg'],
                ['name' => 'Activa 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://mc.bajajfinserv.in/media/catalog/product/h/o/hondaactiva125hsmart2025pearlpreciouswhite_base.jpeg'],
                ['name' => 'Shine 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://asset.autocarindia.com/static/image-galleries/images/20260113_110839_705fd1ef.jpg?w=728&q=75&fm=auto'],
                ['name' => 'SP 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://imgd.aeplcdn.com/1280x720/n/cw/ec/43482/sp-125-right-side-view-2.jpeg?isig=0'],
                ['name' => 'Dio', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://asset.autocarindia.com/static/models/colors/20260605_062218_1159e997.png?w=728&q=75&fm=auto'],
                ['name' => 'Unicorn', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://cdn-s3.autocarindia.com/Honda/unicorn/Honda_Unicorn_1.jpg?w=728&q=75&fm=auto'],
                ['name' => 'CB350', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://cdn.prod.website-files.com/619e376b8bd48359093e2b50/68398411d350501492091e7f_dlx%20pro%20variant%202.webp'],
            ],
            'Kia' => [
                ['name' => 'Seltos', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Kia/Seltos-2026/12770/1765365263735/Glacier-White-Pearl_b5b5b5.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'Sonet', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://www.kia.com/content/dam/kia2/in/en/images/360vr/sonet/sxw5k2g1uhh078/exterior/gb2/08-m.png'],
                ['name' => 'Carens', 'vehicle_type' => 'Car', 'vehicle_category' => 'MUV', 'image_url' => 'https://stimg.cardekho.com/images/car-images/large/Kia/Carens/11623/1772787394998/Clear-White_aeaeae.jpg?impolicy=resize&imwidth=420'],
                ['name' => 'EV6', 'vehicle_type' => 'Car', 'vehicle_category' => 'Crossover', 'image_url' => 'https://imgd.aeplcdn.com/1200x900/n/cw/ec/123399/kia-ev6-right-front-three-quarter0.jpeg?isig=0&wm=0'],
            ],
            'Volkswagen' => [
                ['name' => 'Virtus', 'vehicle_type' => 'Car', 'vehicle_category' => 'Sedan', 'image_url' => 'https://assets.volkswagen.com/is/image/volkswagenag/virtus-sport-gt-line?Zm10PXdlYnAtYWxwaGEmcWx0PTc5JndpZD05NjAmYmZjPW9mZiZiZjg0'],
                ['name' => 'Taigun', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://imgd.aeplcdn.com/664x374/n/xeiqk8b_1929340.jpg?q=80'],
                ['name' => 'Tiguan', 'vehicle_type' => 'Car', 'vehicle_category' => 'SUV', 'image_url' => 'https://gazleyvw.com/images/models/tiguan/colours/white.jpg'],
            ],
            'Royal Enfield' => [
                ['name' => 'Classic 350', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/d5rfolb_2014432.png'],
                ['name' => 'Hunter 350', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://mc.bajajfinserv.in/media/catalog/product/r/o/royalenfieldhunter350metrodapperdapperwhite_additional8.jpeg'],
                ['name' => 'Bullet 350', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/d5rfolb_2014432.png'],
                ['name' => 'Meteor 350', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/j2q9hhb_1871301.jpg'],
                ['name' => 'Himalayan 450', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.royalenfield.com/content/dam/royal-enfield/motorcycles/himalayan/colors/studio-shots/webp/kamet-white/kamet_white_000.webp'],
                ['name' => 'Interceptor 650', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/ovv6seb_1777199.jpg'],
                ['name' => 'Continental GT 650', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://i.pinimg.com/736x/39/02/b2/3902b2e4c1c70ed413d26464328dc526.jpg'],
            ],
            'Bajaj' => [
                ['name' => 'Pulsar 150', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://5.imimg.com/data5/SELLER/Default/2021/6/NH/AN/SE/45461290/bajaj-pulsar-150.png'],
                ['name' => 'Pulsar NS200', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://i.pinimg.com/736x/e9/48/a7/e948a7085e484829d235d6e83c6e4d0a.jpg'],
                ['name' => 'Pulsar N160', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://imgd.aeplcdn.com/1056x594/n/f6oonjb_1959858.jpg?q=80'],
                ['name' => 'Platina 100', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://cdn.bikedekho.com/processedimages/bajaj/platina-100/source/platina-10069aa4ddd588b5.jpg?imwidth=600&impolicy=resize'],
                ['name' => 'Platina 110', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/l4rh3ib_1915492.png'],
                ['name' => 'Avenger Cruise 220', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://m.media-amazon.com/images/I/51UAsPAhpFL._AC_UF1000,1000_QL80_.jpg'],
                ['name' => 'Dominar 400', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/cw/ec/217059/dominar-400-right-front-three-quarter-5.jpeg?isig=0'],
                ['name' => 'Chetak', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://cdn.bikedekho.com/processedimages/bajaj/chetak-c2501/source/chetak-c25016971baf48553a.jpg?imwidth=408&impolicy=resize'],
            ],
            'TVS' => [
                ['name' => 'Apache RTR 160 4V', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://imgd.aeplcdn.com/1280x720/n/cw/ec/97549/apache-rtr-160-4v-right-front-three-quarter-4.jpeg?isig=0'],
                ['name' => 'Apache RTR 200 4V', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/bw/models/colors/tvs-select-model-pearl-white-1697704917523.png'],
                ['name' => 'Jupiter 110', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://imgd.aeplcdn.com/1056x594/n/z2ki7eb_1768813.jpg?q=80'],
                ['name' => 'Jupiter 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://mc.bajajfinserv.in/media/catalog/product/t/v/tvsjupiter125discwhite_base.jpeg'],
                ['name' => 'Raider 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/9cn00ib_1890017.png'],
                ['name' => 'Ntorq 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://www.bikewale.com/n/cw/ec/1/versions/--race-edition1782726050610.jpg'],
                ['name' => 'iQube Electric', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://mc.bajajfinserv.in/media/catalog/product/t/v/tvsiqubeelectric22kwhpearlwhite_additional5.jpeg'],
                ['name' => 'Ronin', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://images.carandbike.com/bike-images/colors/tvs/ronin/tvs-ronin-white.png?v=1766367086'],
            ],
            'Yamaha' => [
                ['name' => 'YZF R15 V4', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.yamaha-motor-india.com/theme/v4/images/webp_images/r_series_all/r15v4/color/white(quickShifter).webp'],
                ['name' => 'MT-15 V2', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.yamaha-motor-india.com/theme/v4/images/webp_images/mt_series/mt15v2/color/ice_fluo_vermillion.webp'],
                ['name' => 'FZ-S FI', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.yamaha-motor-india.com/theme/v4/images/webp_images/fz_series_all/fzs-fi-hybrid/color/icestorm.webp'],
                ['name' => 'RayZR 125 Fi-Hybrid', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://www.yamaha-motor-india.com/theme/v4/images/webp_images/rayzr_all/ray-zr-streetrally125fihybrid/color/vermillion_lcd.webp?v=5'],
                ['name' => 'Aerox 155', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://imgd.aeplcdn.com/664x374/n/bw/models/colors/yamaha-select-model-silver-1713384147992.png?q=80'],
            ],
            'Suzuki Motorcycle' => [
                ['name' => 'Access 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://www.bikewale.com/n/cw/ec/188491/access-125-2025-right-front-three-quarter-2.jpeg?isig=0'],
                ['name' => 'Burgman Street 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://www.bikewale.com/n/2zds98b_1923124.png'],
                ['name' => 'Avenis 125', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Scooter', 'image_url' => 'https://s3.ap-south-1.amazonaws.com/suzuki-website-s3/public-live/uploads/color-images/original/avenis-GLOSSY-Sparkle-Black.png'],
                ['name' => 'Gixxer 150', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/cw/ec/1/versions/--ride-connect-special-edition-obd-2b1740545257332.jpg'],
                ['name' => 'Gixxer SF 250', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://imgd.aeplcdn.com/1056x594/n/llm0ojb_1960216.png?q=80'],
                ['name' => 'V-Strom SX', 'vehicle_type' => 'Two Wheeler', 'vehicle_category' => 'Motorcycle', 'image_url' => 'https://www.bikewale.com/n/12vckhb_1874819.jpg'],
            ],
            'John Deere' => [
                ['name' => '5050 D', 'vehicle_type' => 'Tractor', 'vehicle_category' => 'Tractor', 'image_url' => 'https://johndeere.widen.net/content/j0vcboxf5n/webp/5050d-front-left-dual%20power.webp?crop=true&w=800&h=600&retina=false&keep=c'],
                ['name' => '5310 GearPro', 'vehicle_type' => 'Tractor', 'vehicle_category' => 'Tractor', 'image_url' => 'https://5.imimg.com/data5/SELLER/Default/2021/9/XM/MU/QL/1847974/john-deere-5310-4wd-gearpro-tractor.jpg'],
            ],
            'Swaraj' => [
                ['name' => '744 FE', 'vehicle_type' => 'Tractor', 'vehicle_category' => 'Tractor', 'image_url' => 'https://www.swarajtractors.com/sites/default/files/images/swaraj_744FE_615x473px_191023.png'],
                ['name' => '855 FE', 'vehicle_type' => 'Tractor', 'vehicle_category' => 'Tractor', 'image_url' => 'https://www.swarajtractors.com/sites/default/files/images/Swaraj_855%20FE_615x473px_010923.png'],
            ],
            'Sonalika' => [
                ['name' => 'DI 745 III', 'vehicle_type' => 'Tractor', 'vehicle_category' => 'Tractor', 'image_url' => 'https://images.tractorgyan.com/cdn-cgi/image/width=2048,quality=75,format=auto,fit=contain/uploads/3183/614f35fbac55d_sonalika-DI-745-III-tractorgyan.jpg'],
                ['name' => 'Tiger DI 50', 'vehicle_type' => 'Tractor', 'vehicle_category' => 'Tractor', 'image_url' => 'https://www.sonalika.com/media/product-thumbnail/tg-50-4wd_360x279-1785562571.png'],
            ],
            'Ashok Leyland' => [
                ['name' => 'Oyster', 'vehicle_type' => 'Bus', 'vehicle_category' => 'Bus', 'image_url' => 'https://cdn.motorbazee.com/ImageData/model/800x600/195541.jpg'],
                ['name' => 'Dost Plus', 'vehicle_type' => 'Truck', 'vehicle_category' => 'Light Commercial', 'image_url' => 'https://i.pinimg.com/474x/0d/e7/ea/0de7ea7a5f0356f032c04fb2f8d2de77.jpg'],
                ['name' => 'AVTR 4220', 'vehicle_type' => 'Truck', 'vehicle_category' => 'Heavy Commercial', 'image_url' => 'https://www.carandbike.com/_next/image?url=https%3A%2F%2Fimages.carandbike.com%2Fcms%2Farticles%2F3200714%2FAshok_Leyland_AVTR_1_2022_07_25_T09_03_09_559_Z_545774d474.jpg&w=1920&q=75'],
            ],
            'Eicher' => [
                ['name' => '380 Super DI', 'vehicle_type' => 'Tractor', 'vehicle_category' => 'Tractor', 'image_url' => 'https://images.tractorgyan.com/cdn-cgi/image/width=2048,quality=75,format=auto,fit=contain/uploads/115965/67122df05a334-eicher-380-super-di.png'],
                ['name' => 'Skyline Pro', 'vehicle_type' => 'Bus', 'vehicle_category' => 'Bus', 'image_url' => 'https://cms.eichertrucksandbuses.com/uploads/truck/img/EV-12m-staff-bus.png'],
                ['name' => 'Pro 2049', 'vehicle_type' => 'Truck', 'vehicle_category' => 'Light Commercial', 'image_url' => 'https://cms.eichertrucksandbuses.com/uploads/truck/exterior/8d4854f0e37197214e9ea9dbdeba1502.jpg'],
            ],
            'BharatBenz' => [
                ['name' => '1624', 'vehicle_type' => 'Bus', 'vehicle_category' => 'Bus', 'image_url' => 'https://tridenttrucking.com/wp-content/uploads/elementor/thumbs/Frame1-r1jjpfdpo4mtldrinvdqj3vw5yergksibq9u9j9fic.png'],
                ['name' => '2823R', 'vehicle_type' => 'Truck', 'vehicle_category' => 'Heavy Commercial', 'image_url' => 'https://autobahntrucking.com/storage/app/vehicles/images/Bharatbenz-truck-2823R.jpg'],
            ],
        ];

        $vehicleTypes = VehicleType::all()->keyBy('slug');

        foreach ($modelsByBrand as $brandName => $models) {
            $brand = Brand::firstOrCreate(['name' => $brandName]);

            foreach ($models as $modelData) {
                $typeSlug = match (strtolower($modelData['vehicle_type'] ?? '')) {
                    'car' => 'car',
                    'tractor' => 'tractor',
                    'bus' => 'bus',
                    'truck' => 'truck',
                    'auto_rickshaw', 'auto rickshaw' => 'auto_rickshaw',
                    'two wheeler', 'two_wheeler' => ($modelData['vehicle_category'] ?? '') === 'Scooter' ? 'scooter' : 'bike',
                    'bike', 'motorcycle' => 'bike',
                    'scooter' => 'scooter',
                    default => null,
                };
                $vehicleTypeId = $typeSlug && isset($vehicleTypes[$typeSlug]) ? $vehicleTypes[$typeSlug]->id : null;

                VehicleModel::updateOrCreate(
                    [
                        'brand_id' => $brand->id,
                        'name' => $modelData['name'],
                    ],
                    [
                        'vehicle_type_id' => $vehicleTypeId,
                        'vehicle_type' => $modelData['vehicle_type'],
                        'vehicle_category' => $modelData['vehicle_category'],
                        'image_url' => $modelData['image_url'] ?? null,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
