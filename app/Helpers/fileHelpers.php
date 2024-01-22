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
// function transferSftpFile($path, $file)
// {
//     return Storage::put($path, file_get_contents($file), 'public');
// }

// function storeSftpFile($path, $file)
// {
//     if ($file->getClientOriginalExtension() === 'pdf') {
//         $fileSizeMB = $file->getSize() / 1024 / 1024;
//         if ($fileSizeMB > 5) {
//             $compressed = compressPDF($file);
//             if ($compressed) {
//                 transferSftpFile($path, $file);
//                 unlink($file->path());
//             } else {
//                 // dd('compression failed');
//                 // Compression failed
//                 // echo 'Compression failed or the file is not a PDF.';
//                 // You might want to handle this case appropriately
//             }
//         } else {
//             // ok to transfer
//             transferSftpFile($path, $file);
//         }
//     } else {
//         // File is not a PDF, handle accordingly
//         transferSftpFile($path, $file);
//     }
// }

function filesizeUrl($url) {
	return ($data = @file_get_contents( $url )) ? strlen( $data ) : false;
}

if (!function_exists('getRemoteFileSize')) {
    /**
     * Get the file size from a remote URL.
     *
     * @param string $url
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
    $sftpDisk = Storage::disk('sftp');
    // Open a stream for the local file
    $localStream = fopen($file, 'r');

    if ($localStream === false) {
        return false; // Return false if unable to open local file
    }
    // Write the contents of the local file to the remote file on SFTP
    $result = $sftpDisk->put($path, $localStream);

    // Close the local file stream
    fclose($localStream);

    return $result;
}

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

/**
 * Compresses a PDF file using Ghostscript (gs) library.
 *
 * @param string $filePath The file path of the PDF to be compressed.
 * @return bool Returns true if compression is successful, false otherwise.
 */
function compressPDF($file)
{
    $extension = $file->getClientOriginalExtension();

    if ($extension === 'pdf') {
        try {
            $tempFileName = 'temp_' . Str::random(8);
            $tempFilePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $tempFileName;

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
