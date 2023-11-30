<?php

use Illuminate\Support\Facades\Storage;

/**
 * Store a file on an SFTP disk.
 *
 * @param string $path The path where the file should be stored.
 * @param mixed $file The file to be stored. This can be a file path or an uploaded file object.
 *
 * @return bool|string Returns the stored file path on success, or false on failure.
 */
function storeSftpFile($path, $file)
{
    return Storage::put($path, file_get_contents($file), 'public');
}
// function storeSftpFile($path, $file)
// {
//     // Get an instance of the SFTP disk
//     $sftpDisk = Storage::disk('sftp');

//     // Open a stream for the local file
//     $localStream = fopen($file, 'r');

//     if ($localStream === false) {
//         return false; // Return false if unable to open local file
//     }

//     // Write the contents of the local file to the remote file on SFTP
//     $result = $sftpDisk->put($path, $localStream);

//     // Close the local file stream
//     fclose($localStream);

//     return $result;
// }

/**
 * @param string $url
 * @return string
 */
function getSftpFile($url)
{
    $sftpServer = env('SFTP_URL');
    $path = Storage::disk('sftp')->url($url);
    $directoryPath = $sftpServer . '/maxima';

    return $directoryPath . '/' . $path;
}

/**
 * @param string $uuid
 * @return string
 */
function filePrefix($uuid)
{
    return str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.';
}

/**
 * @param string $url
 * @return bool
 */
function sftpFileExists($url)
{
    return Storage::disk('sftp')->exists($url);
}

/**
 * @param string $url
 * @return bool
 */
function deleteSftpFile($url)
{
    return Storage::disk('sftp')->delete($url);
}
