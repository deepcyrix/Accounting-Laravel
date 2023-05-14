<?php

use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

function auser()
{
    return auth()->user();
}

function getUserAvatar()
{
    if (auser()->avatar) {
        return route('account.users.retrieve', auser()->uuid);
    } else {
        return auser()->initialName();
    }
}

function getDocPrefix($model)
{
    $code = '';
    if ($model) {
        switch (strtolower($model->getTable())) {
            case 'sales_orders':
                $code = 'SO#';
                break;
            case 'invoices':
                $code = 'INV#';
                break;
            case 'payment_requests':
                $code = 'PRF#';
                break;
            case 'cash_vouchers':
                $code = 'CAV#';
                break;
            case 'petty_cash_vouchers':
                $code = 'PCV#';
                break;
            case 'check_vouchers':
                $code = 'CHV#';
                break;
            case 'budget_allocations':
                $code = 'BA#';
                break;
            default:
                $code = '#';
                break;
                // Add more cases for other document types
        }
    }

    return $code;
}

function snakeToWords($string)
{
    return ucwords(str_replace('_', ' ', $string));
}

function underscoreToDash($str)
{
    return str_replace('_', '-', $str);
}

function userSide()
{
    return auser()->type == 'deepend' ? 'deep' : 'portal';
}

function hasBankBalance($date)
{
    $balance = BankBalance::where('date', $date)->count();

    return $balance > 0 ? true : false;
}

function hasBankStatement($date)
{
    $bs = BankStatement::where('date', $date)->count();

    return $bs > 0 ? true : false;
}

function getDynamicFile($orgLogo)
{
    if ($orgLogo) {
        $logoPath = public_path($orgLogo);
        $logoUrl = '';

        if (file_exists($logoPath)) {
            $logoUrl = url($orgLogo);
        } else {
            $logoUrl = config('solarflow.primecc_url') . '/' . $orgLogo;
        }

        return $logoUrl;
    } else {
    }
}

function getPrimeFile($url)
{
    $pathToFile = config('solarflow.primecc_url') . '/storage/' . $url;

    return $pathToFile;
    // return Storage::disk('public')->get($url);
}

function getLocalFile($url)
{
    $pathToFile = url('/') . '/storage/' . $url;

    return $pathToFile;
    // return Storage::disk('public')->get($url);
}

function deleteLocalFile($url)
{
    return Storage::disk('public')->delete($url);
}

function getAwsFile($url)
{
    return Storage::disk('s3')->temporaryUrl($url, '+2 minutes');
}

function directAwsFile($url)
{
    return Storage::disk('s3')->get($url);
}

function deleteAwsFile($url)
{
    return Storage::disk('s3')->delete($url);
}

function pluralize($entity)
{
    return strtolower(Str::studly(Str::plural($entity)));
}

function singularize($entity)
{
    $singular = Str::singular($entity);

    return ucfirst($singular);
}

function prTypeStr($val)
{
    $arr = [
        'ca' => 'Cash Advance (For liquidation)',
        'pca' => 'Project Cash Advance (For liquidation)',
        're' => 'Reimbursement',
        'ip' => 'Invoice Payment',
    ];

    return $arr[$val];
}

function vatBadge($val)
{
    $arr = [
        'VATable' => '<span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">VATable</span>',
        'VAT Exempt' => '<span class="badge bg-teal text-capitalize fw-normal fs-6 mb-2">VAT Exempt</span>',
        'VAT Zero_Rated' => '<span class="badge bg-cyan text-capitalize fw-normal fs-6 mb-2">VAT Zero_Rated</span>',
    ];

    return $arr[$val];
}

function determineName($name)
{
    $full_name = $name;

    $last_name_prefixes = ['dela', 'delos', 'de', 'del', 'la', 'las', 'los', 'y', 'mac', 'mc', 'fitz'];
    $last_name_suffixes = ['jr', 'sr', 'ii', 'iii', 'iv'];

    $words = explode(' ', $full_name);
    $first_name = '';
    $last_name = '';
    $last_name_parts = [];

    for ($i = count($words) - 1; $i >= 0; $i--) {
        $word = $words[$i];
        $normalized_word = strtolower($word);
        if (in_array($normalized_word, $last_name_suffixes)) {
            $last_name_parts[] = $word;
        } elseif (in_array($normalized_word, $last_name_prefixes)) {
            array_unshift($last_name_parts, $word);
        } else {
            if ($last_name == '') {
                $last_name = $word;
            } else {
                $first_name = ($first_name == '' ? $word : $word . ' ' . $first_name);
            }
        }
    }

    // Assemble last name with prefixes and suffixes
    if (!empty($last_name_parts)) {
        $last_name_parts[] = $last_name;
        $last_name = implode(' ', $last_name_parts);
    }

    $result = [];
    array_push($result, $first_name);
    array_push($result, $last_name);

    return $result;
}

function getMime($path)
{
    $mime = substr($path, strrpos($path, '/') + 1);
    $mime = substr($mime, strrpos($mime, '.') + 1);

    return $mime;
}

function emptyFlag($val)
{
    if (is_null($val) || empty($val) || $val == '') {
        return true;
    } else {
        return false;
    }
}

function random_float($min, $max)
{
    return random_int($min, $max - 1) + (random_int(0, PHP_INT_MAX - 1) / PHP_INT_MAX);
}

function generateRandomNumbers($max, $count)
{
    $randoms = [];

    for ($i = 0; $i < $count; $i++) {
        if ($i > 0) {
            while (1) {
                $this_random = random_float(0.1, $max);
                if (!in_array($this_random, $randoms)) {
                    $randoms[] = $this_random;
                    break;
                }
            }
        } else {
            $this_random = random_float(0.999, $max);
            $randoms[] = $this_random;
        }
    }

    $numbers = [];
    $sum_of_randoms = array_sum($randoms);
    foreach ($randoms as $key => $value) {
        $numbers[] = ($value / $sum_of_randoms) * $max;
    }

    return $numbers;
}

function displayFile($path, $href)
{
    $mime = getMime($path);
    $allowed = ['jpeg', 'jpg', 'png', 'docx', 'pdf', 'txt', 'rar', 'zip', 'xlsx', 'xls', 'mp3'];

    if (in_array($mime, $allowed)) {
        if ($mime == 'jpeg' || $mime == 'jpg' || $mime == 'png') {
            return '<a href="' . $href . '">
                <img class="round" src="' . $href . '" width="40" height="40">
              </a>';
        } else {
            return '<a href="' . $href . '">
                <img class="round" src="' . asset('/doi/icons/' . $mime . '.png') . '" width="40" height="40">
              </a>';
        }
    } else {
        return '<a href="' . $href . '">
                <img class="round" src="' . asset('/doi/icons/doc.png') . '" width="40" height="40">
              </a>';
    }
}

function YesNo($bool)
{
    if ($bool) {
        return 'Yes';
    } else {
        return 'No';
    }
}

function chunkWord($str)
{
    if (str_contains($str, '-')) {
        $arr = explode('-', $str);
        $strback = implode(' ', $arr);

        return ucwords($strback);
    } else {
        return ucfirst($str);
    }
}

function getPermissionId($str)
{
    $permission = Permission::where('name', $str)->first();
    $id = $permission->id ?? null;

    return $id;
}

function welcome()
{
    if (date('H') < 12) {
        return 'Good morning';
    } elseif (date('H') > 11 && date('H') < 18) {
        return 'Good afternoon';
    } elseif (date('H') > 17) {
        return 'Good evening';
    }
}

function getMonthName($monthNumber)
{
    return date('M', mktime(0, 0, 0, $monthNumber, 1));
}

function initials($str)
{
    $ret = '';
    foreach (explode(' ', $str) as $word) {
        $ret .= strtoupper($word[0]);
    }

    return $ret;
}

function months($month)
{
    $months = [' ', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    $fy_month = $months[$month];

    return $fy_month;
}

function activeMenu($route, $group = null)
{
    if (Route::currentRouteName() == $route) {
        return 'active';
    } else {
        $routeArr = explode('.', Route::currentRouteName());
        if (isset($routeArr[1])) {
            if ($group == $routeArr[1]) {
                return 'active';
            } else {
                return '';
            }
        } else {
            return '';
        }
    }
}

function activeInflowMenu()
{
    $currentUrl = url()->current();
    $arr = explode('/', $currentUrl);
    if (isset($arr[4]) && $arr[4] == 'inflows') {
        return 'active';
    } else {
        return '';
    }
}

function activeOutflowMenu()
{
    $currentUrl = url()->current();
    $arr = explode('/', $currentUrl);
    if (isset($arr[4]) && $arr[4] == 'outflows') {
        return 'active';
    } else {
        return '';
    }
}

function activeDocMenu()
{
    $currentUrl = url()->current();
    $arr = explode('/', $currentUrl);
    if (isset($arr[4]) && $arr[4] == 'docs') {
        return 'active';
    } else {
        return '';
    }
}

function activeBankingMenu()
{
    $currentUrl = url()->current();
    $arr = explode('/', $currentUrl);
    if (isset($arr[4]) && $arr[4] == 'banking') {
        return 'active';
    } else {
        return '';
    }
}

function activeFundsMenu()
{
    $currentUrl = url()->current();
    $arr = explode('/', $currentUrl);
    if (isset($arr[4]) && $arr[4] == 'funds') {
        return 'active';
    } else {
        return '';
    }
}

function activeReportsMenu()
{
    $currentUrl = url()->current();
    $arr = explode('/', $currentUrl);
    if (isset($arr[4]) && $arr[4] == 'reports') {
        return 'active';
    } else {
        return '';
    }
}

function activeSettingsMenu()
{
    $currentUrl = url()->current();
    $arr = explode('/', $currentUrl);
    if (isset($arr[4]) && $arr[4] == 'settings') {
        return 'active';
    } else {
        return '';
    }
}

function vaultin($string)
{
    do {
        $cipher = cleanvaultin($string);
    } while (str_contains($cipher, '/'));

    return $cipher;
}

//OpenSSL hashing
function cleanvaultin($string)
{
    $cipher_method = 'aes-128-ctr';
    $enc_key = openssl_digest(php_uname(), 'SHA256', true);
    $enc_iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipher_method));
    $crypted_token = openssl_encrypt($string, $cipher_method, $enc_key, 0, $enc_iv) . '::' . bin2hex($enc_iv);
    unset($token, $cipher_method, $enc_key, $enc_iv);

    return $crypted_token;
}

function vaultout($crypted_token)
{
    list($crypted_token, $enc_iv) = explode('::', $crypted_token);
    $cipher_method = 'aes-128-ctr';
    $enc_key = openssl_digest(php_uname(), 'SHA256', true);
    $token = openssl_decrypt($crypted_token, $cipher_method, $enc_key, 0, hex2bin($enc_iv));
    unset($crypted_token, $cipher_method, $enc_key, $enc_iv);

    return $token;
}

function quote()
{
    return Collection::make([
        '“The past reflects eternally between two mirrors -the bright mirror of words and deeds, and the dark one, full of things we didn\'t do or say.”
            ― Gregory David Roberts, Shantaram',
        'An unexamined life is not worth living. - Socrates',
        'Be present above all else. - Naval Ravikant',
        'Happiness is not something readymade. It comes from your own actions. - Dalai Lama',
        'He who is contented is rich. - Laozi',
        'I begin to speak only when I am certain what I will say is not better left unsaid - Cato the Younger',
        'If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius',
        'It is not the man who has too little, but the man who craves more, that is poor. - Seneca',
        'It is quality rather than quantity that matters. - Lucius Annaeus Seneca',
        'Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci',
        'Let all your things have their places; let each part of your business have its time. - Benjamin Franklin',
        'No surplus words or unnecessary actions. - Marcus Aurelius',
        'Order your soul. Reduce your wants. - Augustine',
        'Simplicity is an acquired taste. - Katharine Gerould',
        'Simplicity is the consequence of refined emotions. - Jean D\'Alembert',
        'Simplicity is the essence of happiness. - Cedric Bledsoe',
        'Simplicity is the ultimate sophistication. - Leonardo da Vinci',
        'Smile, breathe, and go slowly. - Thich Nhat Hanh',
        'The only way to do great work is to love what you do. - Steve Jobs',
        'The whole future lies in uncertainty: live immediately. - Seneca',
        'Very little is needed to make a happy life. - Marcus Antoninus',
        'Waste no more time arguing what a good man should be, be one. - Marcus Aurelius',
        'Well begun is half done. - Aristotle',
        'When there is no desire, all things are at peace. - Laozi',
        'Because you are alive, everything is possible. - Thich Nhat Hanh',
        'Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh',
        'Life is available only in the present moment. - Thich Nhat Hanh',
        'The best way to take care of the future is to take care of the present moment. - Thich Nhat Hanh',
        'Romans 8:38-39 "For I am convinced that neither death nor life, neither angels nor demons, neither the present nor the future, nor any powers, neither height nor depth, nor anything else in all creation, will be able to separate us from the love of God that is in Christ Jesus our Lord."',
        'Lamentations 3:22-23 "The steadfast love of the LORD never ceases; his mercies never come to an end; they are new every morning; great is your faithfulness."',
        'John 15:13 "Greater love has no one than this: to lay down one\'s life for one\'s friends."',
        'Ephesians 3:20 "Now to him who is able to do immeasurably more than all we ask or imagine, according to his power that is at work within us."',
        'Psalm 27:12 "The LORD is my light and my salvation; whom shall I fear? The LORD is the stronghold of my life; of whom shall I be afraid?"',
        'John 4:18 "There is no fear in love. But perfect love drives out fear, because fear has to do with punishment. The one who fears is not made perfect in love."',
        'Romans 8:31
        "What, then, shall we say in response to these things? If God is for us, who can be against us?"',
        'Romans 15:13 "May the God of hope fill you with all joy and peace as you trust in him, so that you may overflow with hope by the power of the Holy Spirit."',
        'Psalm 31:24 "Be strong, and let your heart take courage, all you who wait for the LORD!"',
        'Isaiah 41:10 "Fear not, for I am with you; be not dismayed, for I am your God; I will strengthen you, I will help you, I will uphold you with my righteous right hand."',
        'Mark 10:27 "Jesus looked at them and said, \'With man it is impossible, but not with God. For all things are possible with God.\'"',
        '1 Corinthians 15:58 "Therefore, my beloved brothers, be steadfast, immovable, always abounding in the work of the LORD, knowing that in the LORD your labor is not in vain."',
        '"Don\'t ever discount the wonder of your tears. They can be healing waters and a stream of joy. Sometimes they are the best words the heart can speak.”
            ― William P. Young, The Shack',
        '“...if anything matters then everything matters. Because you are important, everything you do is important. Every time you forgive, the universe changes; every time you reach out and touch a heart or a life, the world changes; with every kindness and service, seen or unseen, my purposes are accomplished and nothing will be the same again.”
            ― Wm. Paul Young, The Shack',
        '“True love never forces.”
        ― William P. Young, The Shack',
        '“Relationships are never about power, and one way to avoid the will to power is to choose to limit oneself- to serve.”
        ― Wm. Paul Young, The Shack',

    ])->random();
}
