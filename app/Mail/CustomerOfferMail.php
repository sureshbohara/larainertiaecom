<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerOfferMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectText;
    public $bodyText;
    public $customerName;
    public $productList;
    public $flashSaleEndDate;

    public function __construct($subjectText, $bodyText, $customerName, $productList, $flashSaleEndDate)
    {
        $this->subjectText = $subjectText;
        $this->bodyText = $bodyText;
        $this->customerName = $customerName;
        $this->productList = $productList;
        $this->flashSaleEndDate = $flashSaleEndDate;
    }

    public function build()
    {
        return $this->subject($this->subjectText)
                    ->view('emails.customer_offer')
                    ->with([
                        'bodyText' => $this->bodyText,
                        'customerName' => $this->customerName,
                        'productList' => $this->productList,
                        'flashSaleEndDate' => $this->flashSaleEndDate,
                    ]);
    }
}
