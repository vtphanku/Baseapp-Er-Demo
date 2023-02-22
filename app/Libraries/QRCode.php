<?php
/**
 * QRCode
 * @noinspection PhpUndefinedClassInspection
 * @noinspection PhpUndefinedNamespaceInspection
 * @noinspection PhpMultipleClassDeclarationsInspection
 */
namespace App\Libraries;

use App\Traits\LogTrait;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelInterface;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelMedium;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelQuartile;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\Writer\PngWriter;
use Exception;
use InvalidArgumentException;
use RuntimeException;

/**
 * Generates QR Codes
 * Generates QR Codes images.
 *
 * This library requires the QR-Code package by Endroid to be installed via Composer.
 *
 * Use the following in the root of this project to install the QR-Code package.
 * `composer require endroid/qr-code`
 *
 * @see https://github.com/endroid/qr-code
 * @version 1.3.0_136_6354218_2023-02-22_13:13:07
 * @package App\Libraries
 * @copyright Virginia Tech, All Rights Reserved.
 */
class QRCode
{
    // Use the log trait.
    use LogTrait;

    /** @var string[] The possible error correction levels. */
    const IMAGE_ERROR_CORRECTION_LEVELS = [
        0 => 'High',
        2 => 'Medium',
        1 => 'Low',
        3 => 'Quartile'
    ];

    /** @var int Defines the width and height, in pixels, of the QR code image generated. */
    private int $imageWidth = 350;
    /** @var int Defines the margin width, in pixels, around the QR code. */
    private int $imageMargin = 10;

    /** @var string Defines the encoding of the data in the QR code. */
    private string $encoding = 'UTF-8';

    /** @var string Defines the logo file if used. */
    private string $imageLogoFile = 'assets/shield_128.png';
    /** @var int Defines the width, in pixels, of the logo to be used in the QR code. */
    private int $imageLogoWidth = 175;
    /** @var bool Determines if the logo will be included in the QR code. */
    private bool $useImageLogo = FALSE;

    /** @var string Defines the label presented at the bottom of the QR code image. */
    private string $imageLabel = '';
    /** @var int Defines the red level of the label text. */
    private int $imageLabelRedLevel = 0;
    /** @var int Defines the green level of the label text. */
    private int $imageLabelGreenLevel = 0;
    /** @var int Defines the blue level of the label text. */
    private int $imageLabelBlueLevel = 0;
    /** @var bool Determines if the image label will be used. */
    private bool $useImageLabel = FALSE;

    /** @var int Defines the red level of the foreground of the QR code. */
    private int $imageForegroundRedLevel = 107;
    /** @var int Defines the green level of the foreground of the QR code. */
    private int $imageForegroundGreenLevel = 25;
    /** @var int Defines the blue level of the foreground of the QR code. */
    private int $imageForegroundBlueLevel = 52;

    /** @var int Defines the red level of the background of the QR code. */
    private int $imageBackgroundRedLevel = 255;
    /** @var int Defines the green level of the background of the QR code. */
    private int $imageBackgroundGreenLevel = 255;
    /** @var int Defines the blue level of the background of the QR code. */
    private int $imageBackgroundBlueLevel = 255;

    /** @var string Determines the error correction level to be used. */
    private string $errorCorrectionLevel = self::IMAGE_ERROR_CORRECTION_LEVELS[0];
    /** @var ErrorCorrectionLevelInterface The instantiated error correction level object. */
    private ErrorCorrectionLevelInterface $setErrorCorrectionLevel;

    /** @var string Defines the path where the QR code image will be stored on the file system. */
    private string $imageWritePath = '';

    /** @var string Stores the calculated QR image path. */
    private string $calculatedImagePath = '';
    /** @var string Stores the calculated logo image path. */
    private string $calculatedLogoPath = '';

    /**
     * Constructor
     * @param string $imageWritePath The location on the file system where the QR code will be stored.
     * @param string $imageLogoFile (optional) The location of where the image logo is stored on the file system.
     * @throws InvalidArgumentException If the image write path is invalid.
     * @throws InvalidArgumentException If the logo path is invalid.
     */
    public function __construct(string $imageWritePath = '', string $imageLogoFile = '')
    {
        $this->setImageWritePath($imageWritePath);

        if (!empty($imageLogoFile)) {
            $this->setImageLogoFile($imageLogoFile);
        }
    } // End __construct

    /**
     * Sets the file system location where the generated QR code image should be placed.
     * @param string $imageWritePath The image write path.
     * @throws InvalidArgumentException If the image write path is invalid.
     */
    public function setImageWritePath(string $imageWritePath = ''): void
    {
        if (empty($imageWritePath)) {
            $this->logMessage('Invalid write path provided for QR code generation.', LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException('Invalid write path provided for QR code generation.',
                INVALID_ARGUMENT_EXCEPTION);
        }

        $calculatedImagePath = realpath($imageWritePath);

        // Determining if the image write path actually exists.
        if ($calculatedImagePath === FALSE) {
            // The image write path does not actually exist.
            $this->logMessage('The QR code image write path does not exist.', LOG_LEVEL_WARNING);
            throw new InvalidArgumentException('The QR code image write path does not exist.',
                RUNTIME_EXCEPTION);
        }

        $this->imageWritePath = $imageWritePath;
        $this->calculatedImagePath = $imageWritePath . DIRECTORY_SEPARATOR;
    } // End generateQRCode

    /**
     * Sets the logo that should be used within the generated QR code.
     * @param string $imageLogoFile The logo.
     * @throws InvalidArgumentException If the specified logo path is invalid.
     */
    public function setImageLogoFile(string $imageLogoFile = ''): void
    {
        if (empty($imageLogoFile)) {
            $this->logMessage('Invalid image logo file provided for QR code generation.', LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException('Invalid image logo file provided for QR code generation.',
                INVALID_ARGUMENT_EXCEPTION);
        }

        $calculatedLogoPath = realpath($imageLogoFile);

        // Determining if the image write path actually exists.
        if ($calculatedLogoPath === FALSE) {
            // The image write path does not actually exist.
            $this->logMessage('The provided logo path is invalid.', LOG_LEVEL_WARNING);
            throw new InvalidArgumentException('The provided logo path is invalid.',
                RUNTIME_EXCEPTION);
        }

        $this->imageLogoFile = $imageLogoFile;
        $this->calculatedLogoPath = $calculatedLogoPath;
        $this->setUseImageLogo(TRUE);
    } // End errorCorrectionLevelFactory

    /**
     * Determines if the image logo should be used within the generated QR code.
     * @param bool $useImageLogo Uses the image logo if true.
     * @throws RuntimeException If the logo file is indicated to be used but no logo path was provided.
     */
    public function setUseImageLogo(bool $useImageLogo): void
    {
        if ($useImageLogo && empty($this->calculatedLogoPath)) {
            $this->logMessage('QR code image logo was indicated to be used but no logo path was provided.',
                LOG_LEVEL_CRITICAL);
            throw new RuntimeException(
                'QR code image logo was indicated to be used but no logo path was provided.',
                RUNTIME_EXCEPTION
            );
        }

        $this->useImageLogo = $useImageLogo;
    } // End setImageWidth

    /**
     * Generates a QR code and returns the file path to the generated file.
     * @param string $data The data to be stored in the generated QR code.
     * @param string $fileName The name of the generated QR code file.
     * @throws Exception If the QR code image could not be created.
     * @throws InvalidArgumentException If no data is provided.
     * @throws InvalidArgumentException If the filename is invalid.
     * @throws InvalidArgumentException If the specified filename already exists in write path.
     */
    public function generateQRCode(string $data = '', string $fileName = '', bool $returnDataUri = FALSE): string
    {

        if (empty($data)) {
            $this->logMessage('Invalid data provided for QR code image generation.');
            throw new InvalidArgumentException('Invalid data provided for QR code image generation.',
                INVALID_ARGUMENT_EXCEPTION);
        }

        if (empty($fileName)) {
            $this->logMessage('Invalid file name provided for QR code image generation.');
            throw new InvalidArgumentException('Invalid file name provided for QR code image generation.',
                INVALID_ARGUMENT_EXCEPTION);
        }

        if (file_exists($this->calculatedImagePath . $fileName)) {
            $this->logMessage('Provided filename already exists.', LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException('Provided filename already exists.',
                INVALID_ARGUMENT_EXCEPTION);
        }

        // Instantiating the PNG writer.
        $writer = new PngWriter();
        $logo = NULL;
        $label = NULL;

        if ($this->useImageLogo) {
            $logo = Logo::create($this->calculatedLogoPath)->setResizeToWidth($this->imageLogoWidth);
        }

        if ($this->useImageLabel) {
            $label = Label::create($this->imageLabel)
                ->setTextColor(new Color(
                    $this->imageLabelRedLevel,
                    $this->imageLabelGreenLevel,
                    $this->imageLabelBlueLevel));
        }

        $qrCode = \Endroid\QrCode\QrCode::create($data)
            ->setEncoding(new Encoding($this->encoding))
            ->setErrorCorrectionLevel($this->errorCorrectionLevelFactory($this->errorCorrectionLevel))
            ->setSize($this->imageWidth)
            ->setMargin($this->imageMargin)
            //->setRoundBlockSizeMode(new RoundBlockSizeModeMargin())
            ->setForegroundColor(new Color(
                $this->imageForegroundRedLevel,
                $this->imageForegroundGreenLevel,
                $this->imageForegroundBlueLevel))
            ->setBackgroundColor(new Color(
                $this->imageBackgroundRedLevel,
                $this->imageBackgroundGreenLevel,
                $this->imageBackgroundBlueLevel
            ));

        $result = $writer->write($qrCode, $logo, $label);
        $result->saveToFile($this->calculatedImagePath . $fileName);

        if ($returnDataUri) {
            return $result->getDataUri();
        }

        return $this->calculatedImagePath . $fileName;
    } // End setImageMargin

    /**
     * Sets the foreground image color, via RGB, to be used on the QR code image.
     * Requirements:
     *      $red: > 0 && < 256
     *      $green: > 0 && < 256
     *      $blue: > 0 && < 256
     * @param int $red The red value.
     * @param int $green The green value.
     * @param int $blue The blue value.
     * @return void
     * @throws InvalidArgumentException If the red, green, or blue value is invalid.
     * @noinspection PhpUnused
     */
    public function setBackgroundColor(int $red = 0, int $green = 0, int $blue = 0)
    {
        if (!$this->validateColorLevels($red, $green, $blue)) {
            $this->logMessage("Invalid color integer provided.", LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException("Invalid color integer provided.",
                INVALID_ARGUMENT_EXCEPTION);
        }

        $this->imageForegroundRedLevel = $red;
        $this->imageForegroundGreenLevel = $green;
        $this->imageForegroundBlueLevel = $blue;
    } // End setEncoding

    /**
     * Returns true if, and only if, the all the specified color values are valid.
     * @param int $red The red value.
     * @param int $green The green value.
     * @param int $blue The blue value.
     * @return bool True if all the value are valid.
     */
    private function validateColorLevels(int $red = 0, int $green = 0, int $blue = 0): bool
    {
        if ($red <= 0 || $green <= 0 || $blue <= 0 || $red > 255 || $green > 255 || $blue > 255) {
            return FALSE;
        }

        return TRUE;
    } // End setImageLogoFile

    /**
     * Sets the foreground image color, via RGB, to be used on the QR code image.
     * Requirements:
     *      $red: > 0 && < 256
     *      $green: > 0 && < 256
     *      $blue: > 0 && < 256
     * @param int $red The red value.
     * @param int $green The green value.
     * @param int $blue The blue value.
     * @return void
     * @throws InvalidArgumentException If the red, green, or blue value is invalid.
     * @noinspection PhpUnused
     */
    public function setForegroundColor(int $red = 0, int $green = 0, int $blue = 0)
    {
        if (!$this->validateColorLevels($red, $green, $blue)) {
            $this->logMessage("Invalid color integer provided.", LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException("Invalid color integer provided.",
                INVALID_ARGUMENT_EXCEPTION);
        }

        $this->imageForegroundRedLevel = $red;
        $this->imageForegroundGreenLevel = $green;
        $this->imageForegroundBlueLevel = $blue;
    } // End setErrorCorrectionLevel

    /**
     * Sets the error correction level that should be used when generating the QR code image.
     * @param string $errorCorrectionLevel The error correction level.
     * @throws InvalidArgumentException If the specified error correction level is invalid.
     * @noinspection PhpUnused
     */
    public function setErrorCorrectionLevel(string $errorCorrectionLevel): void
    {
        if (!in_array($errorCorrectionLevel, self::IMAGE_ERROR_CORRECTION_LEVELS)) {
            $this->logMessage('Invalid error correction level was provided.', LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException("Invalid error correction level was provided.",
                INVALID_ARGUMENT_EXCEPTION);
        }

        $this->errorCorrectionLevel = $errorCorrectionLevel;
    }

    /**
     * Sets the encoding of the label.
     * @param string $encoding The label encoding.
     * @noinspection PhpUnused
     */
    public function setEncoding(string $encoding): void
    {
        $this->encoding = $encoding;
    } // End setUseImageLogo

    /**
     * Returns an error correction level object.
     * @param string $errorCorrectionLevel The error correction level to return.
     * @return ErrorCorrectionLevelHigh|ErrorCorrectionLevelLow|ErrorCorrectionLevelMedium|ErrorCorrectionLevelQuartile
     * @throws InvalidArgumentException If an invalid error correction level is provided.
     */
    private function errorCorrectionLevelFactory(string $errorCorrectionLevel = '')
    {
        switch($errorCorrectionLevel) {
            case self::IMAGE_ERROR_CORRECTION_LEVELS[0]:
                return new ErrorCorrectionLevelHigh();

            case self::IMAGE_ERROR_CORRECTION_LEVELS[1]:
                return new ErrorCorrectionLevelMedium();

            case self::IMAGE_ERROR_CORRECTION_LEVELS[2]:
                return new ErrorCorrectionLevelLow();

            case self::IMAGE_ERROR_CORRECTION_LEVELS[3]:
                return new ErrorCorrectionLevelQuartile();

            default:
                $this->logMessage("An invalid QR code error correction level was provided.",
                    LOG_LEVEL_CRITICAL);

                throw new InvalidArgumentException("An invalid QR code error correction level was provided.",
                    RUNTIME_EXCEPTION);
        }
    } // End setImageLabel

    /**
     * Sets the width, in pixels, for the generated QR code image.
     * @param int $imageWidth The image width in pixels.
     * @throws InvalidArgumentException If the width is invalid.
     * @noinspection PhpUnused
     */
    public function setImageWidth(int $imageWidth): void
    {
        if ($imageWidth <= 0) {
            $this->logMessage('Invalid image width provided.', LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException("Invalid image width provided.",
                INVALID_ARGUMENT_EXCEPTION);
        }

        $this->imageWidth = $imageWidth;
    } // End setUseImageLabel

    /**
     * Sets the margin, in pixels, for the generated QR code image.
     * @param int $imageMargin The image margin in pixels.
     * @throws InvalidArgumentException If the margin is invalid.
     * @noinspection PhpUnused
     */
    public function setImageMargin(int $imageMargin): void
    {
        if ($imageMargin <= 0) {
            $this->logMessage('Invalid image margin provided.', LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException("Invalid image margin provided.",
                INVALID_ARGUMENT_EXCEPTION);
        }

        $this->imageMargin = $imageMargin;
    } // End setImageWritePath

    /**
     * Sets the image label to be used in the generated QR code.
     * @param string $imageLabel The image label.
     * @throws InvalidArgumentException If an invalid image label is provided.
     * @noinspection PhpUnused
     */
    public function setImageLabel(string $imageLabel = ''): void
    {
        if (empty($imageLabel)) {
            $this->logMessage('Invalid image label provided', LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException('Invalid image label provided.',
                INVALID_ARGUMENT_EXCEPTION);
        }

        $this->useImageLabel = TRUE;
        $this->imageLabel = $imageLabel;
    } // End setLabelColor

    /**
     * Determines if the image label will be used.
     * @param bool $useImageLabel The image label will be used if TRUE.
     * @throws RuntimeException If the image label was indicated to be used but no label was provided.
     * @noinspection PhpUnused
     */
    public function setUseImageLabel(bool $useImageLabel): void
    {
        if ($useImageLabel && empty($this->imageLabel)) {
            $this->logMessage('QR code image label was indicated to be used but no label was provided.',
                LOG_LEVEL_CRITICAL);
            throw new RuntimeException(
                'QR code image label was indicated to be used but no label was provided.',
                INVALID_ARGUMENT_EXCEPTION);
        }

        $this->useImageLabel = $useImageLabel;
    } // End setForegroundColor

    /**
     * Sets the width of the image logo in pixels.
     * @param int $imageLogoWidth The width of the logo in pixels.
     * @throws InvalidArgumentException If the logo width is invalid.
     * @noinspection PhpUnused
     */
    public function setImageLogoWidth(int $imageLogoWidth): void
    {
        if ($imageLogoWidth <= 0) {
            $this->logMessage("An invalid image logo with was provided.", LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException("An invalid image logo width was provided.",
                INVALID_ARGUMENT_EXCEPTION);
        }
        $this->imageLogoWidth = $imageLogoWidth;
    } // End setBackgroundColor

    /**
     * Sets the color, via RGB, to be used on the image label.
     * Requirements:
     *      $red: > 0 && < 256
     *      $green: > 0 && < 256
     *      $blue: > 0 && < 256
     * @param int $red The red value.
     * @param int $green The green value.
     * @param int $blue The blue value.
     * @return void
     * @throws InvalidArgumentException If the red, green, or blue value is invalid.
     * @noinspection PhpUnused
     */
    public function setLabelColor(int $red = 0, int $green = 0, int $blue = 0)
    {
        if (!$this->validateColorLevels($red, $green, $blue)) {
            $this->logMessage("Invalid color integer provided.", LOG_LEVEL_CRITICAL);
            throw new InvalidArgumentException("Invalid color integer provided.",
                INVALID_ARGUMENT_EXCEPTION);
        }

        $this->imageLabelRedLevel = $red;
        $this->imageLabelGreenLevel = $green;
        $this->imageLabelBlueLevel = $blue;
    } // End validateColorLevels
} // End QRCode

/* Do not include closing PHP tag. */
