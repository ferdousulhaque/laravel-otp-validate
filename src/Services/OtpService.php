<?php


namespace Ferdous\OtpValidator\Services;


use Ferdous\OtpValidator\Constants\DBStates;
use Ferdous\OtpValidator\Object\OtpRequestObject;
use Ferdous\OtpValidator\Object\OtpValidateRequestObject;

class OtpService
{
    /**
     * Generates a numeric OTP using a cryptographically secure source.
     * The first digit is never 0. Length defaults to config('otp.digit').
     *
     * @param int|null $digit
     * @return string
     */
    public static function otpGenerator(?int $digit = null)
    {
        $digit = $digit ?? (int) config('otp.digit', 4);
        $res = '';
        for ($i = 0; $i < $digit; $i++) {
            $res .= (string) random_int($i === 0 ? 1 : 0, 9);
        }
        return $res;
    }

    /**
     * @param OtpRequestObject $request
     * @param $otp
     * @param $uuid
     * @return mixed
     */
    public static function createOtpRecord(OtpRequestObject $request, $otp, $uuid)
    {
        return DatabaseServices::createOtpRecord($request, $otp, $uuid);
    }

    /**
     * @param $uuid
     * @param int $resend
     * @return mixed
     */
    public static function findRequest($uuid, $resend = 0){
        return DatabaseServices::findUuidAvailable($uuid, $resend);
    }

    /**
     * @param OtpRequestObject $request
     * @return mixed
     */
    public static function expireOldOtpRequests(OtpRequestObject $request){
        return DatabaseServices::expireOld($request);
    }

    /**
     * @param OtpValidateRequestObject $request
     * @param $state
     */
    public static function updateTo(OtpValidateRequestObject $request, $state): void{
        DatabaseServices::updateTo($request, $state);
    }

    /**
     * @param OtpValidateRequestObject $request
     */
    public static function updateRetry(OtpValidateRequestObject $request): void{
        DatabaseServices::updateRetry($request);
    }

    /**
     * Atomically consumes one validation attempt. Returns false when the
     * request is no longer open or the retry limit is exhausted.
     */
    public static function claimAttempt(OtpValidateRequestObject $request): bool{
        return DatabaseServices::claimAttempt($request, (int) config('otp.max-retry')) === 1;
    }

    /**
     * Atomically marks the request as used. Returns false if it was already consumed.
     */
    public static function markUsed(OtpValidateRequestObject $request): bool{
        return DatabaseServices::markUsed($request) === 1;
    }

    public static function countResend(OtpRequestObject $request){
        return DatabaseServices::countResend($request);
    }
}
