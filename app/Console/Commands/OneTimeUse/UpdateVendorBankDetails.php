<?php

namespace App\Console\Commands\OneTimeUse;

use App\Models\Vendor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateVendorBankDetails extends Command
{
    protected $signature = 'maxima:one-time:update-vendor-bank-details
        {--apply : Apply the updates (without this option, only preview changes)}';

    protected $description = 'Update vendor bank details from the one-time command template';

    private const VENDORS = [
        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'CITY AND LAND MEGAPLAZA INC.',
                'code' => 'VS260201T1Q4L00002',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'CHINABANK CORPORATION',
                'bank_number' => '2120098314',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'PAULO EMMANUEL GLIPO',
                'code' => 'VS2602017ZBF500073',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09175350306',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'KING FIRE EXTINGUISHER MANUFACTURING',
                'code' => 'VS260201KR9PX00488',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'SECURITY BANK',
                'bank_number' => '0000031573232',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'LAKECITY CATERING SERVICES',
                'code' => 'VS260201QIX8500499',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '1809215659',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'HEART OF THE CITY CONDOMINIUM ASSOCIATION INC',
                'code' => 'VND26020179CYK00537',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '0603060511781',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'IHOPE DIGITAL INCORPORATED',
                'code' => 'VS260201SGEKK00190',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'ASIA UNITED BANK',
                'bank_number' => '056010001296',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'ZEEONE TRUCKING SERVICES',
                'code' => 'VS260201PEC0U00196',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '3323310245',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'ERIC NEIL GARCIA TENCHAVES',
                'code' => 'VS260201D99UY00517',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09177669939',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'MEDARDO REY DEVERA',
                'code' => 'VS2602010DNGB00455',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'CHINABANK BANKING CORP',
                'bank_number' => '105602037106',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'GROUNDWATCH GEOPHYSICAL SURVEYING SERVICES',
                'code' => 'VS26020157HKL00511',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '000800006902',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'PROPERTY INTERACTIVE MARKETING ENTERPRISE  REALTY CORP.',
                'code' => 'VS260201FRXIE00487',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '6367636028769',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'GOH MANAGEMENT INC.',
                'code' => 'VS2602011PLVB00520',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '2257225515898',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'MAC J PEST CONTROL SERVICES',
                'code' => 'VS260201XH6ES00202',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '3627362805771',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'JERSON SIMACON MATUGAS',
                'code' => 'VS260201NT2JE00519',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09158718883',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'REIEL FORBISS CONSTRUCTION SERVICE',
                'code' => 'VS260201QDYE400206',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'CHINABANK SAVINGS',
                'bank_number' => '602800003148',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'MARY GRACE R GAMMAD',
                'code' => 'VS260201W1SK500525',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'SECURITY BANK',
                'bank_number' => '09171527417',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'KPI ELEVATORS, INC',
                'code' => 'VS2602015E6U700522',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '0011166482',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'JUBEM COMPUTER SUPPLIES AND REPAIR SERVICES',
                'code' => 'VS260201QXO5X00526',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '9849072789',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'QUALIS FORTI CONSTRUCTION AND DEVELOPMENT CORP.',
                'code' => 'VS260201A6LIJ00528',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'SECURITY BANK',
                'bank_number' => '0000025634157',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'PRISMO PRINT SHOP',
                'code' => 'VS2602015NN6Y00268',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'SECURITY BANK',
                'bank_number' => '0811043699001',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'SPECTACON INC.',
                'code' => 'VS2602012JOME00529',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '3561048295',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'JESUS VALENCIA TALACAY',
                'code' => 'VS2602014DS2Y00290',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '0073007810254',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'TAGAYTAY FONTAINE VILLAS HOME OWNERS ASSOCIATION INC.',
                'code' => 'VS2602017Y6SA00040',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'SECURITY BANK',
                'bank_number' => '0000034550682',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'STEVEN J DY',
                'code' => 'VS260201KRNF900299',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '2596010899',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'NOW CORPORATION',
                'code' => 'VS260201MAWPU00311',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '000590085761',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'KOLLAB GURU GROUP INC.',
                'code' => 'VS260201YSM3F00122',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '001860001959',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'RHEA MAUREEN ESTAYO',
                'code' => 'VS260201FEIAV00412',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BDO',
                'bank_number' => '008570331504',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'MICHELLE SANCHEZ BAMBA',
                'code' => 'VS26020159P3900329',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BDO',
                'bank_number' => '010940002809',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'FERNANDO GUEVARA AND PARTNERS INC.',
                'code' => 'VS260201T3PBO00456',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '3021405077',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'APERTURE MULTI-MEDIA ADVERTISING',
                'code' => 'VS260201A7A5D00343',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '4453445545750',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'CLASSYPRO PHILS CORPORATION',
                'code' => 'VS260201DQPEO00356',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '002600019139',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'KATHLEEN JOY M MESIA',
                'code' => 'VS26020129RR300370',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '100010185426',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'CARE CHANNELS SOCIAL ENTERPRISES INC',
                'code' => 'VS260201VT0QJ00521',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '0567056521115',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'JOHN OLIVER FALCUTILA MONGIS',
                'code' => 'VS26020168WS400375',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '1269116117',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'DEEPOFFICE INC.',
                'code' => 'VS260201H81BM00387',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '3521108974',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Ivy  Sembrana',
                'code' => 'VND260202ZDPIN00541',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '9649160527',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'BAHAY SA PINAS USA INC.',
                'code' => 'VS2602012L4IP00210',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '0931002325',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'WEB.COM.PH INC.',
                'code' => 'VND260205ZZHVA00544',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '000310033846',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'ADC Consulting OPC',
                'code' => 'VND260205FZZWP00543',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '001950006077',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Rogelio  Rodriguez Jr.',
                'code' => 'VND260219ZP9CJ00576',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '4006915679',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'KIMBHERLY M CAMU',
                'code' => 'VND260302UGRJ800588',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '109678074434',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Ciara Mae P. Quilo',
                'code' => 'VND260306JPKMF00592',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '4479293762',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Danilo Bartolome Billones',
                'code' => 'VND260316RIZHP00593',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09308088192',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Ailyn  Macalindong',
                'code' => 'VND260224S588200579',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09273679325',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'ELIZABETH  RUADAP',
                'code' => 'VND260319EY99J00598',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09063261420',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Q2 HR Solutions Inc',
                'code' => 'VND260330VT4KQ00605',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '3771018784',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'AJCB ORTEGA CONSTRUCTION',
                'code' => 'VND260324FU67000603',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '8706237108',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Jyn P. Altamirano-Ugmad',
                'code' => 'VND260316LCFGQ00595',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '0639077247',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Cafirma Ong & Co CPAs',
                'code' => 'VND26050443VDE00615',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '000100019389',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Ara Mae  Dayson',
                'code' => 'VND260518IAVVK00633',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09751806249',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Mary Jane  Sunga',
                'code' => 'VND260518ZWX9700635',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09363845690',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'KC  Herrera',
                'code' => 'VND260518448V600632',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09353880108',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Ivy Joy  Antalan',
                'code' => 'VND260608OEZZ900648',
            ],
            'bank_details' => [
                'bank_type' => 'digital',
                'bank_name' => 'GOTYME',
                'bank_number' => '010668785457',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Thadine Signage Enterprise',
                'code' => 'VND260602JUJXB00639',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'AUB',
                'bank_number' => '066010008385',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Raul Luzong Printing Services',
                'code' => 'VND260602D42FJ00642',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09065659488',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'JAILEEN ZAPANTA BROCANTE',
                'code' => 'VS2602012E20600535',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '2989055049',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'FORMALUM INDUSTRIES INC',
                'code' => 'VS260201YPTIB00527',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '4677467010332',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Idiyanale Business Consultancy Corp',
                'code' => 'VND260626595MA00661',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '000320024970',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Arnold & Tony Printing Services',
                'code' => 'VND260622VAKI100657',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09053863488',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Rochelle  Alfiler',
                'code' => 'VND260714Y2R4700670',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09294161167',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Kristine  Cuesta',
                'code' => 'VND260714Q499Y00671',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09303016436',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Jovelyn  Lamis',
                'code' => 'VND260714H8DTU00672',
            ],
            'bank_details' => [
                'bank_type' => 'digital',
                'bank_name' => 'GOTYME',
                'bank_number' => '017840221120',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Yup Coffee House',
                'code' => 'VND260711KSDRG00664',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'AUB',
                'bank_number' => '103010005035',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Wendel  Camposano',
                'code' => 'VND260714NCXTK00669',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'MAYA',
                'bank_number' => '09650916621',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'RESPONSIBLE INTERNET SUSTAINABILITY EFFORT INC',
                'code' => 'VS260201AG0BV00490',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '001430004967',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Infravia Construction and Development Corp.',
                'code' => 'VND2602056RL9900542',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'CTBC BANK',
                'bank_number' => '008940061159',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'AQUARII Purified Water Refilling Station',
                'code' => 'VND260727EK25J00679',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09296632137',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Edmund Fernandez Casilon',
                'code' => 'VND2608200S93X00689',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BDO',
                'bank_number' => '004080378788',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'QUALIS FORTI CONSTRUCTION AND DEVELOPMENT CORP.',
                'code' => 'VS260201A6LIJ00528',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'AUB',
                'bank_number' => '016010229250',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'CHARMEE QUEEN MALLARI',
                'code' => 'VND260908OK2B300693',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '0669052869',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'BETHY MAE  BADIOLA',
                'code' => 'VND260908JYLKZ00697',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '3529506286',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'ALL AQUA WATER STATION',
                'code' => 'VND2609141Z1Y500701',
            ],
            'bank_details' => [
                'bank_type' => 'ewallet',
                'bank_name' => 'GCASH',
                'bank_number' => '09498458599',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'CYNTHIA PECASO ROSARIO',
                'code' => 'VND260911XL5GS00699',
            ],
            'bank_details' => [
                'bank_type' => 'digital',
                'bank_name' => 'MARIBANK',
                'bank_number' => '17424680617',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Ronald Abiva Ancheta',
                'code' => 'VND260921J6LFI00704',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '4480011207',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Marksign Corporation',
                'code' => 'VND260921UMPVA00705',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '6377637507717',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'MINDFUSE INC.',
                'code' => 'VND260929F77ZP00710',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'BPI',
                'bank_number' => '4853069014',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'Maria Camille  Rosario',
                'code' => 'VND261002OQKEO00713',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'UNIONBANK',
                'bank_number' => '109646582288',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'MAKATICORP MANAGEMENT INC',
                'code' => 'VND2602091NPVM00546',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '0187018570161',
            ],
        ],

        [
            'organization_id' => 31,
            'vendor' => [
                'entry' => 'MAKATICORP MANAGEMENT INC',
                'code' => 'VND2602091NPVM00546',
            ],
            'bank_details' => [
                'bank_type' => 'traditional',
                'bank_name' => 'METROBANK',
                'bank_number' => '0187018570161',
            ],
        ],
    ];

    public function handle(): int
    {
        if (self::VENDORS === []) {
            $this->error('Add at least one vendor to the VENDORS template before running this command.');

            return self::FAILURE;
        }

        $updates = [];

        foreach (self::VENDORS as $index => $details) {
            $validationError = $this->validateDetails($details);

            if ($validationError !== null) {
                $this->error('Vendor template entry ' . ($index + 1) . ': ' . $validationError);

                return self::FAILURE;
            }

            $vendors = Vendor::query()
                ->where('organization_id', $details['organization_id'])
                ->where('code', $details['vendor']['code'])
                ->get();

            if ($vendors->count() !== 1) {
                $this->error(sprintf(
                    'Expected exactly one vendor for organization %d and code "%s"; found %d.',
                    $details['organization_id'],
                    $details['vendor']['code'],
                    $vendors->count()
                ));

                return self::FAILURE;
            }

            $vendor = $vendors->first();

            if ($vendor->entry !== $details['vendor']['entry']) {
                $this->error(sprintf(
                    'Vendor entry mismatch for code "%s": expected "%s", found "%s".',
                    $details['vendor']['code'],
                    $details['vendor']['entry'],
                    $vendor->entry ?? ''
                ));

                return self::FAILURE;
            }

            $updates[] = [
                'vendor' => $vendor,
                'details' => $details,
            ];
        }

        $this->table(
            ['Organization', 'Vendor Entry', 'Code', 'Bank Type', 'Bank Name', 'Account (last 4)'],
            array_map(fn (array $update): array => [
                $update['details']['organization_id'],
                $update['details']['vendor']['entry'],
                $update['details']['vendor']['code'],
                $update['details']['bank_details']['bank_type'],
                $update['details']['bank_details']['bank_name'],
                '****' . substr($update['details']['bank_details']['bank_number'], -4),
            ], $updates)
        );

        if (! $this->option('apply')) {
            $this->comment('Preview only. Review the template, then run again with --apply to save changes.');

            return self::SUCCESS;
        }

        if (! $this->confirm('Apply these bank-detail updates?')) {
            $this->warn('No vendor bank details were changed.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($updates): void {
            foreach ($updates as $update) {
                $update['vendor']->forceFill([
                    'bank_type' => $update['details']['bank_details']['bank_type'],
                    'bank_name' => $update['details']['bank_details']['bank_name'],
                    'bank_number' => $update['details']['bank_details']['bank_number'],
                ])->save();
            }
        });

        $this->info(count($updates) . ' vendor bank-detail record(s) updated.');

        return self::SUCCESS;
    }

    private function validateDetails(array $details): ?string
    {
        if (! isset($details['organization_id']) || ! is_numeric($details['organization_id']) || (int) $details['organization_id'] < 1) {
            return 'Set a valid organization_id.';
        }

        foreach (['entry', 'code'] as $field) {
            $value = $details['vendor'][$field] ?? null;
            if (! is_string($value) || trim($value) === '' || str_starts_with($value, 'REPLACE WITH ')) {
                return 'Set a real vendor finder value for vendor.' . $field . '.';
            }
        }

        foreach (['bank_name', 'bank_number'] as $field) {
            $value = $details['bank_details'][$field] ?? null;
            if (! is_string($value) || trim($value) === '' || str_starts_with($value, 'REPLACE WITH ')) {
                return 'Set a real value for bank_details.' . $field . '.';
            }
        }

        if (! in_array($details['bank_details']['bank_type'] ?? null, ['traditional', 'digital', 'ewallet'], true)) {
            return 'bank_type must be traditional, digital, or ewallet.';
        }

        $bankName = $details['bank_details']['bank_name'];
        $bankNumber = $details['bank_details']['bank_number'];
        $bankType = $details['bank_details']['bank_type'];

        if (strtoupper($bankName) !== $bankName || strlen($bankName) > 100) {
            return 'bank_name must be uppercase and no longer than 100 characters.';
        }

        if (! ctype_digit($bankNumber) || strlen($bankNumber) > 20) {
            return 'bank_number must contain digits only and be no longer than 20 digits.';
        }

        $accountNumberLength = strlen($bankNumber);
        $hasValidAccountNumberLength = match ($bankType) {
            'traditional' => $accountNumberLength >= 10 && $accountNumberLength <= 16,
            'digital' => $accountNumberLength >= 10 && $accountNumberLength <= 16,
            'ewallet' => $accountNumberLength === 11,
        };

        if (! $hasValidAccountNumberLength) {
            return 'bank_number length does not match the selected bank_type.';
        }

        return null;
    }
}
