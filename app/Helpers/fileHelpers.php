<?php

use Illuminate\Support\Facades\Storage;

function filesizeUrl($url)
{
    return ($data = @file_get_contents($url)) ? strlen($data) : false;
}

if (! function_exists('getRemoteFileSize')) {
    /**
     * Get the file size from a remote URL.
     *
     * @param  string  $url
     * @return int|false File size in bytes or false on failure
     */
    function getRemoteFileSize($url)
    {
        // Open a file pointer to the URL
        $fp = fopen($url, 'rb');

        if ($fp === false) {
            return false;
        }

        // Get the file size
        $filesize = strlen(stream_get_contents($fp));
        fclose($fp);

        return $filesize;
    }
}

function storeSftpFile($path, $file)
{
    $defaultDisk = config('filesystems.default'); //sftp
    $sftpDisk = Storage::disk($defaultDisk);
    // Open a stream for the local file
    $localStream = fopen($file, 'r');

    if ($localStream === false) {
        return false; // Return false if unable to open local file
    }
    // Write the contents of the local file to the remote file on SFTP
    $result = $sftpDisk->put($path, $localStream);
    fclose($localStream);

    return $result;
}

/**
 * @param  string  $url
 * @return string
 */
function getSftpFile($file) //for mediafiles
{
    $sftpServer = env('SFTP_URL');
    $location = env('APP_NAME_LOWERCASE') ?? 'maxima';
    $path = Storage::disk($file->disk)->url($file->attachment);
    $directoryPath = $sftpServer.'/'.$location;

    return $directoryPath.'/'.$path;
}

function getSftpStaticFile($url) //for static files
{
    $sftpServer = env('SFTP_URL');
    $location = env('APP_NAME_LOWERCASE') ?? 'maxima';
    $path = Storage::disk('sftp')->url($url);
    $directoryPath = $sftpServer.'/'.$location;

    return $directoryPath.'/'.$path;
}

/**
 * Delete a file from the SFTP server.
 *
 * @param  string  $url  The URL or path to the file on the SFTP server.
 * @return bool True if the file was deleted successfully, false otherwise.
 */
// function deleteSftpFile($url)
// {
//     try {
//         $sftpDisk = Storage::disk('sftp');
//         $path = $sftpDisk->path($url);

//         if ($sftpDisk->exists($url)) {
//             return $sftpDisk->delete($url);
//         } else {
//             return false;
//         }
//     } catch (Exception $e) {
//         return false;
//     }
// }

/**
 * @param  string  $uuid
 * @return string
 */
function filePrefix($uuid)
{
    return str_replace(' ', '_', $uuid).'_'.rand(10, 1000).'.';
}

/**
 * @param  string  $url
 * @return bool
 */
function sftpFileExists($url)
{
    return Storage::disk('sftp')->exists($url);
}

/**
 * @param  string  $url
 * @return bool
 */
function deleteSftpFile($url)
{
    return Storage::disk('sftp')->delete($url);
}

/**
 * Compresses a PDF file using Ghostscript (gs) library.
 *
 * @param  string  $filePath  The file path of the PDF to be compressed.
 * @return bool Returns true if compression is successful, false otherwise.
 */
function compressPDF($file)
{
    $extension = $file->getClientOriginalExtension();

    if ($extension === 'pdf') {
        try {
            $tempFileName = 'temp_'.Str::random(8);
            $tempFilePath = sys_get_temp_dir().DIRECTORY_SEPARATOR.$tempFileName;

            $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook \
                            -dNOPAUSE -dQUIET -dBATCH -dNODOWNSAMPLE -sOutputFile={$tempFilePath} {$file->path()}";

            exec($command);
            $compressedContent = file_get_contents($tempFilePath);
            unlink($tempFilePath); // Delete the temporary file

            return $compressedContent; // Return the compressed file content
        } catch (\Exception $e) {
            dd($e);
            // return false; // Compression failed
        }
    }

    return false; // File is not a PDF, no compression performed
}

function scanDirectory($directory = '')
{
    $allFiles = [];
    $files = Storage::files($directory);
    $directories = Storage::directories($directory);

    foreach ($files as $file) {
        $allFiles[] = $file;
    }

    foreach ($directories as $dir) {
        $allFiles = array_merge($allFiles, scanDirectory($dir));
    }

    return $allFiles;
}

function isImage($extension)
{
    return in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
}

function isDocument($extension)
{
    return in_array($extension, ['pdf', 'doc', 'docx', 'txt']);
}
