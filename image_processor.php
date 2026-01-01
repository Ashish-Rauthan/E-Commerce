<?php
/**
 * Processes a SINGLE uploaded image file: resizes, compresses, and saves as WebP.
 *
 * @param array $file A single file array from the $_FILES superglobal (e.g., ['tmp_name' => ..., 'name' => ..., 'type' => ...]).
 * @param string $destination_directory The directory to save the new image.
 * @param string $base_filename A unique name for the file WITHOUT extension.
 * @param int $max_width The target maximum width for the image.
 * @param int $quality The WebP quality setting (0-100, 80 is a good default).
 * @return string|false The path to the new WebP image on success, or false on failure.
 */
function processAndSaveImage(array $file, string $destination_directory, string $base_filename, int $max_width = 1024, int $quality = 80) {
    $original_file_path = $file['tmp_name'];

    // Check if it's a valid uploaded file for security
    if (!is_uploaded_file($original_file_path)) {
        error_log("Security violation: Attempted to process a non-uploaded file: " . $original_file_path);
        return false;
    }

    // Get image properties
    $file_info = @getimagesize($original_file_path);
    if (!$file_info) {
        error_log("Invalid image file provided: " . $file['name']);
        return false;
    }

    list($original_width, $original_height) = $file_info;
    $mime_type = $file_info['mime'];

    // Create an image resource from the original file
    $source_image = null;
    switch ($mime_type) {
        case 'image/jpeg':
            $source_image = @imagecreatefromjpeg($original_file_path);
            break;
        case 'image/png':
            $source_image = @imagecreatefrompng($original_file_path);
            break;
        case 'image/webp':
            $source_image = @imagecreatefromwebp($original_file_path);
            break;
        default:
            error_log("Unsupported image type: {$mime_type}");
            return false; // Unsupported image type
    }

    if (!$source_image) {
        error_log("Failed to create image resource from {$original_file_path}");
        return false;
    }

    // Calculate new dimensions while preserving aspect ratio
    $aspect_ratio = $original_width / $original_height;
    if ($original_width > $max_width) {
        $new_width = $max_width;
        $new_height = (int)($max_width / $aspect_ratio);
    } else {
        $new_width = $original_width;
        $new_height = $original_height;
    }

    // Create the new image canvas
    $destination_image = imagecreatetruecolor($new_width, $new_height);
    
    // --- CRITICAL FIX FOR PNG TRANSPARENCY ---
    if ($mime_type == 'image/png' || $mime_type == 'image/webp') {
        imagealphablending($destination_image, false);
        imagesavealpha($destination_image, true);
        $transparent = imagecolorallocatealpha($destination_image, 255, 255, 255, 127);
        imagefilledrectangle($destination_image, 0, 0, $new_width, $new_height, $transparent);
    }

    // Resize the image with higher quality resampling
    imagecopyresampled($destination_image, $source_image, 0, 0, 0, 0, $new_width, $new_height, $original_width, $original_height);

    // Ensure the destination directory exists
    if (!is_dir($destination_directory)) {
        if (!mkdir($destination_directory, 0775, true)) { // Use 0775 for better permissions
             error_log("Failed to create directory: {$destination_directory}");
             return false;
        }
    }

    // Save the final image as WebP
    $final_path = rtrim($destination_directory, '/') . '/' . $base_filename . '.webp';
    
    if (!imagewebp($destination_image, $final_path, $quality)) {
        error_log("Failed to save webp image at {$final_path}");
        // Clean up memory on failure
        imagedestroy($source_image);
        imagedestroy($destination_image);
        return false;
    }

    // Clean up memory
    imagedestroy($source_image);
    imagedestroy($destination_image);

    // Return the path of the newly created file
    return $final_path;
}
?>