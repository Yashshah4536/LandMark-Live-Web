<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once  APPPATH . '/third_party/Behat/Transliterator/Transliterator.php';
require_once  APPPATH . '/third_party/jeroendesloovere/vcard/VCard.php';

use JeroenDesloovere\VCard\VCard;

class PhpVCard
{
    public function getCard($data)
    {
        $vcardObj = new VCard();

        // add personal data
        $vcardObj->addName($data->family_surname, $data->first_name, $data->middle_name, $data->pfc_no);

        foreach ($data->mobile_numbers as $mobile_number) 
        {
            $vcardObj->addPhoneNumber($mobile_number->mobile_no, $mobile_number->mobile_name);
        }

        foreach ($data->family_members as $family_member) 
        {
            $vcardObj->addPhoneNumber($family_member->mobile_no, $family_member->first_name . ' (' . $family_member->relation . ')');
        }

        foreach ($data->emails as $email) 
        {
			$vcardObj->addEmail($email->email_address, $email->email_name);
        }

        $vcardObj->addAddress($data->address1, $data->address2, $data->address3 . ', ' . $data->sub_city, $data->city, $data->state, $data->pincode, $data->country, 'Home');
        
        return $vcardObj->getOutput();
    }

    public function getMemberCard($data)
    {
        $vcardObj = new VCard();

        // add personal data
        $vcardObj->addName($data->family_surname, $data->first_name, $data->middle_name, $data->pfc_no);
        $vcardObj->addPhoneNumber($data->mobile_no, $data->first_name);
        
        return $vcardObj->getOutput();
    }
}
