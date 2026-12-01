<?php

use App\Models\Module;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

//
/**
 * Authentication and User Management.
 *
 * @return \App\Models\User|null
 */
function auser()
{
    return auth()->user();
}


function lastLoggedIn($user)
{
    if (! isset($user->last_seen) || empty($user->last_seen) || is_null($user->last_seen)) {
        return '..';
    } else {
        return \Carbon\Carbon::parse($user->last_seen)->diffForHumans();
    }
}

function decimalToPercent($decimal)
{
    if (! is_numeric($decimal)) {
        return '0.00%'; // Gracefully return zero percent
    }

    if ($decimal == 0) {
        return '0.00%';
    }

    return number_format($decimal * 100, 2).'%';
}

function repColor($value)
{
    return $value > 0 ? 'green' : ($value == 0 ? 'yellow' : 'pink');
}

/**
 * @return string
 */
function getUserAvatar()
{
    if (auser()->avatar) {
        return route('account.users.retrieve', auser()->uuid);
    } else {
        return auser()->initialName();
    }
}

/**
 * @return string
 */
function userside()
{
    return auser()->type == 'deepend' ? 'portal' : 'portal'; // Old Code revamp needed but careful this method is used in most files.
}

/**
 * @param  string  $searchValue
 * @return bool
 */
function permissionsCheck($searchValue)
{
    $currentUser = session('current_user');
    // $permissions = $currentUser->getAllPermissions();
    // if (in_array($searchValue, $permissions)) {
    //     return true;
    // } else {
    //     return false;
    // }

    return $currentUser && $currentUser->can($searchValue);
}

function format_tin($value): string
{
    $digits = preg_replace('/\D/', '', (string) $value);

    if (strlen($digits) === 9) {
        return substr($digits, 0, 3) . '-' . substr($digits, 3, 3) . '-' . substr($digits, 6, 3);
    }

    return (string) $value;
}

function normalize_tin($value): string
{
    return preg_replace('/\D/', '', (string) $value);
}

//String Manipulation and Formatting:
/**
 * @param  \Illuminate\Database\Eloquent\Model  $model
 * @return string
 */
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

/**
 * Format a given number of bytes into a human-readable string representation.
 *
 * @param  int|float  $bytes  The number of bytes to format.
 * @param  int  $precision  (Optional) The number of decimal places to round the result to. Default is 2.
 * @return string A string representing the formatted bytes with appropriate units (e.g., B, KB, MB, GB, TB).
 */
function formatBytes($bytes, $precision = 2)
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];

    $bytes = max($bytes, 0); // Ensure that $bytes is non-negative.
    // Calculate the appropriate unit and exponent for the given number of bytes.
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    // Ensure that $pow doesn't exceed the maximum unit available in $units array.
    $pow = min($pow, count($units) - 1);

    $bytes /= (1 << (10 * $pow));

    return round($bytes, $precision).' '.$units[$pow];
}

/**
 * @param  string  $str
 * @return string
 */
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

/**
 * @param  string  $str
 * @return string
 */
function pluralize($entity)
{
    return strtolower(Str::studly(Str::plural($entity)));
}

function kebize($entity)
{
    return strtolower(Str::slug(Str::plural($entity), '-'));
}

/**
 * @param  string  $str
 * @return string
 */
function singularize($entity)
{
    $singular = Str::singular($entity);

    return ucfirst($singular);
}

function kebabToPascal($kebab)
{
    return singularize(str_replace('-', '', ucwords($kebab, '-')));
}

function pascalToWords($input)
{
    $words = preg_split('/(?=[A-Z])/', $input);
    $result = implode(' ', array_map('ucfirst', $words));

    return Str::plural($result);
}

function pascalToKebab($str)
{
    $pattern = '/(?<!^)([A-Z])/';
    $kebabCase = strtolower(preg_replace($pattern, '-$1', $str));
    $trimmed = ltrim($kebabCase, '-');

    return Str::plural($trimmed);
}

function kebabToSubModule($kebab)
{
    $kebab = str_replace('-vouchers', '', $kebab);

    return singularize(str_replace('-', '', ucwords($kebab, '-')));
}

function kebabToSnake($kebab)
{
    $snake = str_replace('-', '_', $kebab);

    return strtolower(singularize($snake));
}

function decToWhole($decimal)
{
    return number_format($decimal, 0, '', '');
}

/**
 * @param  string  $val
 * @return string
 */
function prTypeStr($val)
{
    $arr = [
        'ca' => 'Cash Advance (For liquidation)',
        'pca' => 'Project Cash Advance (For liquidation)',
        're' => 'Reimbursement',
        'ip' => 'Invoice Payment',
        'dr' => 'Disbursement Request',
        'tp' => 'Telex Payment',
    ];

    return $arr[$val];
}

function moduleCategory($module)
{
    $modules = [
        'sales-invoices' => 'sales',
        'service-billings' => 'service',
        'progress-billing-invoices' => 'progress-billing',
        'sales-orders' => 'sales',
        'job-orders' => 'service',
    ];

    return $modules[$module];
}

/**
 * @param  string  $str
 * @param boolean $excludeReports
 * @return object
 */
function getDocModules(array $options = [], $excludeReports = true)
{
    /*
    |------------------------------------------------------------
    | Options
    |------------------------------------------------------------
    | include_groups => ['transactional']
    | exclude_groups => ['reports', 'master', 'system']
    | include        => ['Payment Request']
    | exclude        => ['Journal Entry']
     */

    $defaults = [
        'include_groups' => ['transactional'],
        'exclude_groups' => [],
        'include'        => [],
        'exclude'        => [],
    ];

    $options = array_merge($defaults, $options);

    // Resolve group names into module names
    $groupMap = [
        'transactional' => \App\Utils\ModuleGroups::TRANSACTIONAL,
        'master'        => \App\Utils\ModuleGroups::MASTER_DATA,
        'system'        => \App\Utils\ModuleGroups::SYSTEM,
        'reports'       => \App\Utils\ModuleGroups::REPORTS,
    ];

    $allowed = collect();

    foreach ($options['include_groups'] as $group) {
        $allowed = $allowed->merge($groupMap[$group] ?? []);
    }

    // Add explicit includes
    $allowed = $allowed->merge($options['include']);

    // Remove excluded groups
    foreach ($options['exclude_groups'] as $group) {
        $allowed = $allowed->diff($groupMap[$group] ?? []);
    }

    // Remove explicit excludes
    $allowed = $allowed->diff($options['exclude']);


    return Module::with('verbs')
        ->whereIn('name', $allowed->unique()->values())
        ->get();
}

function getSafePermissions($module)
{
    $verbs = collect($module->verbs->pluck('name')->toArray())
        ->filter(function($value)use($module){
            return in_array($value, [
                'list',
                'view',
                'create',
                'update',
                'delete',
                'permanent-delete',
                'restore',
                'import',
                'export',
                'print',
                'approver',
                'reconcile',
                'review',
            ]);
        })->toArray();
    return $verbs;
}

/**
 * @param  string  $val
 * @return string
 */
function projectBadge($val)
{
    $arr = [
        'not-started' => 'muted',
        'in-progress' => 'blue',
        'on-hold' => 'yellow',
        'completed' => 'green',
        'cancelled' => 'pink',
    ];

    return $arr[$val];
}

/**
 * @param  string  $val
 * @return string
 */
function vatBadge($val)
{
    $arr = [
        'VATable' => '<span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">VATable</span>',
        'VAT Exempt' => '<span class="badge bg-teal text-capitalize fw-normal fs-6 mb-2">VAT Exempt</span>',
        'VAT Zero_Rated' => '<span class="badge bg-cyan text-capitalize fw-normal fs-6 mb-2">VAT Zero_Rated</span>',
    ];

    return $arr[$val];
}

//Data and File` handling
/**
 * @param  string|mixed  $file
 * @return \Illuminate\Contracts\Routing\UrlGenerator|string|void
 */
function getDynamicFile($file)
{
    if ($file) {
        // Check if the file exists in the public disk (in the public directory)
        $publicPath = public_path($file);
        $fileExistsInPublicDisk = file_exists($publicPath);

        if ($fileExistsInPublicDisk) {
            // Generate the public URL for the file
            $fileUrl = url($file);
        } else {
            // The file doesn't exist in the public disk, assume it's in the storage directory
            // Generate the URL using the 'storage' disk configuration
            $fileUrl = Storage::disk('public')->url($file);

            // If the file doesn't exist in the 'storage' disk as well, use the fallback URL
            if (! $fileUrl) {
                $fileUrl = config('solarflow.primecc_url').'/'.$file;
            }
        }

        return $fileUrl;
    } else {
        // Return null or handle the case when $file is empty
        return null;
    }
}

/**
 * @param  string  $url
 * @return string
 */
function getLocalFile($url)
{
    $pathToFile = url('/').'/storage/'.$url;

    return $pathToFile;
}

/**
 * @param  string  $url
 * @return bool
 */
function deleteLocalFile($url)
{
    return Storage::disk('public')->delete($url);
}

/**
 * @param  string  $url
 * @return string
 *
 * @throws \RuntimeException
 */
function getAwsFile($url)
{
    return Storage::disk('s3')->temporaryUrl($url, '+2 minutes');
}

/**
 * @param  string  $url
 * @return string|null
 */
function directAwsFile($url)
{
    return Storage::disk('s3')->get($url);
}

/**
 * @param  string  $url
 * @return bool
 */
function deleteAwsFile($url)
{
    return Storage::disk('s3')->delete($url);
}

/**
 * Converts a size in bytes to a human-readable format with appropriate units (GB, MB, KB, or Bytes).
 *
 * @param  int  $sizeInBytes  The size in bytes to be formatted.
 * @return string A formatted string representing the size in a human-readable manner.
 */
function formatFileSize($sizeInBytes)
{
    if ($sizeInBytes >= 1073741824) {
        return round($sizeInBytes / 1073741824, 2).' GB';
    } elseif ($sizeInBytes >= 1048576) {
        return round($sizeInBytes / 1048576, 2).' MB';
    } elseif ($sizeInBytes >= 1024) {
        return round($sizeInBytes / 1024, 2).' KB';
    } else {
        return $sizeInBytes.' Bytes';
    }
}

/**
 * Get the size of a file at the specified path in a human-readable format (with appropriate units).
 *
 * @param  string  $path  The path to the file whose size is to be determined.
 * @return string|mixed A formatted string representing the size in a human-readable manner, or 'File not found' if the file does not exist.
 */
function getFileSize($path)
{
    if (Storage::disk('sftp')->exists($path)) {
        $fileSizeBytes = Storage::disk('sftp')->size($path);

        return formatFileSize($fileSizeBytes);
    } else {
        return 'File not found';
    }
}

/**
 * @param  string  $path
 * @return string
 */
function getMime($path)
{
    $mime = substr($path, strrpos($path, '/') + 1);
    $mime = substr($mime, strrpos($mime, '.') + 1);

    return $mime;
}

/**
 * @param  string  $val
 * @return bool
 */
function emptyFlag($val)
{
    if (is_null($val) || empty($val) || $val == '') {
        return true;
    } else {
        return false;
    }
}

/**
 * @param  int  $min
 * @param  int  $max
 * @return int
 */
function random_float($min, $max)
{
    return random_int($min, $max - 1) + (random_int(0, PHP_INT_MAX - 1) / PHP_INT_MAX);
}

/**
 * @param  int  $max
 * @param  int  $count
 * @return array<int>
 */
function generateRandomNumbers($max, $count)
{
    $randoms = [];

    for ($i = 0; $i < $count; $i++) {
        if ($i > 0) {
            while (1) {
                $this_random = random_float(0.1, $max);
                if (! in_array($this_random, $randoms)) {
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

/**
 * @param  string  $path
 * @param  string  $href
 * @return string
 */
function displayFile($path, $href)
{
    $mime = getMime($path);
    $allowed = ['jpeg', 'jpg', 'png', 'docx', 'pdf', 'txt', 'rar', 'zip', 'xlsx', 'xls', 'mp3'];

    if (in_array($mime, $allowed)) {
        if ($mime == 'jpeg' || $mime == 'jpg' || $mime == 'png') {
            return '<a href="'.$href.'">
                <img class="round" src="'.$href.'" width="40" height="40">
              </a>';
        } else {
            return '<a href="'.$href.'">
                <img class="round" src="'.asset('/doi/icons/'.$mime.'.png').'" width="40" height="40">
              </a>';
        }
    } else {
        return '<a href="'.$href.'">
                <img class="round" src="'.asset('/doi/icons/doc.png').'" width="40" height="40">
              </a>';
    }
}

/**
 * @param  bool  $bool
 * @return string
 */
function YesNo($bool)
{
    if ($bool) {
        return 'Yes';
    } else {
        return 'No';
    }
}

//Menu Management
/**
 * @param  string  $route
 * @param  string  $group
 * @return string
 */
function activeMenu($route, $group = null)
{
    $currentRoute = Route::currentRouteName();
    $routeArr = explode('.', $currentRoute);

    if ($currentRoute == $route ||
        ($group && isset($routeArr[1]) && $group == $routeArr[1])) {
        return 'active';
    }

    return '';
}

function activeSideMenu($route, $label = null)
{
    $currentRoute = Route::currentRouteName();
    if ($currentRoute == $route ||
        (Str::contains(request()->route()->getName(), $label))) {
        return 'active';
    }

    return '';
}

/**
 * @param  string  $segment
 * @return string
 */
function activeMenuByUrlSegment($segment)
{
    $currentUrl = url()->current();
    $arr = explode('/', $currentUrl);

    if (isset($arr[4]) && $arr[4] == $segment) {
        return 'active';
    }

    return '';
}

function activeInflowMenu()
{
    return activeMenuByUrlSegment('inflows');
}

function activeOutflowMenu()
{
    return activeMenuByUrlSegment('outflows');
}

function activeDocMenu()
{
    return activeMenuByUrlSegment('docs');
}

function activeBankingMenu()
{
    return activeMenuByUrlSegment('banking');
}

function activeFundsMenu()
{
    return activeMenuByUrlSegment('funds');
}

function activeReportsMenu()
{
    return activeMenuByUrlSegment('reports');
}

function activeBackofficeMenu()
{
    return activeMenuByUrlSegment('backoffice');
}

function activeSettingsMenu()
{
    return activeMenuByUrlSegment('settings');
}

//security
/**
 * @param  mixed  $string
 * @return string
 */
function vaultin($string)
{
    do {
        $cipher = cleanvaultin($string);
    } while (str_contains($cipher, '/'));

    return $cipher;
}

/**
 * @param  string  $string
 * @return string
 */
function cleanvaultin($string)
{
    $cipher_method = 'aes-128-ctr';
    $enc_key = openssl_digest(php_uname(), 'SHA256', true);
    $enc_iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipher_method));
    $crypted_token = openssl_encrypt($string, $cipher_method, $enc_key, 0, $enc_iv).'::'.bin2hex($enc_iv);
    unset($token, $cipher_method, $enc_key, $enc_iv);

    return $crypted_token;
}

/**
 * @param  string  $crypted_token
 * @return string|false
 *
 * @throws \RuntimeException
 */
function vaultout($crypted_token)
{
    [$crypted_token, $enc_iv] = explode('::', $crypted_token);
    $cipher_method = 'aes-128-ctr';
    $enc_key = openssl_digest(php_uname(), 'SHA256', true);
    $token = openssl_decrypt($crypted_token, $cipher_method, $enc_key, 0, hex2bin($enc_iv));
    unset($crypted_token, $cipher_method, $enc_key, $enc_iv);

    return $token;
}

function appendQueryParams(array $query)
{
    return request()->fullUrlWithQuery($query);
}

/**
 * Parse the database collectible type into readable string.
 *
 * @return string
 */
function parseCollectibleType(string $type)
{
    return ucwords(str($type)->replace('_', ' ')->toString());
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



/**
 * Check if approval policy is enabled for a specific document type
 * @param string $documentType The document type to check (e.g., 'payment-requests')
 * @param int|null $organizationId The organization ID (defaults to current user's organization)
 * @return bool Returns true if policy is enabled or doesn't exist (default behavior), false if disabled
 */
function isApprovalPolicyEnabledForDocType(string $documentType, ?int $organizationId = null): bool
{
    $organizationId ??= auser()->organization->id;

    $policy = \App\Models\Core\Settings\ApprovalPolicy::where('organization_id', $organizationId)
        ->where('document_type', $documentType)
        ->first();

    // If no policy exists, return true (default enabled)
    if (!$policy) {
        return true;
    }

    return $policy->is_enabled;
}

function handleReviewNotification(Model $model, string $type, string $reviewDecision)
{
    $user = auser();
    $creator = $model->creator ?? $user;

    $usersToNotify = collect();

    if ($model->organization) {
        $usersToNotify = $model->organization->users()
            ->where('users.id', '!=', $user->id)
            ->get();
    }

    if ($creator && $creator->id != $user->id) {
        $usersToNotify->push($creator);
    }

    if (method_exists($model, 'assignees')) {
        $model->assignees()
            ->whereIn('type', ['reviewer', 'approver'])
            ->where('assignee_id', '!=', $user->id)
            ->get()
            ->each(fn($a) => $usersToNotify->push($a->assignee));
    }

    foreach ($usersToNotify->unique('id') as $notifyUser) {
        try {
            if ($type === 'reviewing') {
                $notifyUser->notify(
                    new \App\Notifications\DocumentReviewNotification($model,  $reviewDecision)
                );
            } else {
                $notifyUser->notify(
                    new \App\Notifications\DocumentApprovedNotification($model)
                );
            }
        } catch (\Exception $e) {
            Log::error("Failed to send notification to user {$notifyUser->id}: ".$e->getMessage());
        }
    }
}
