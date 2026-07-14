<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class SettingsRequest extends FormRequest
{
   
    public function authorize(){
        return true;
    }

    public function rules(){
        return [
            'system_name'         => 'nullable|string|max:255',
            'email'               => 'nullable|email|max:255',
            'extra_email'         => 'nullable|email|max:255',
            'phone'               => 'nullable|string|max:15',
            'extra_phone'         => 'nullable|string|max:15',
            'address'             => 'nullable|string|max:500',
            'opening_hr'          => 'nullable|string|max:255',
            'work_hours'          => 'nullable|string|max:255',
            'facebook'            => 'nullable|url|max:255',
            'twitter'             => 'nullable|url|max:255',
            'linkedin'            => 'nullable|url|max:255',
            'instagram'           => 'nullable|url|max:255',
            'youtube'             => 'nullable|url|max:255',
            'tiktok'              => 'nullable|url|max:255',
            'google_map'          => 'nullable',
            'footer_copyright'   => 'nullable',

            'favicon'             => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',
            'logo'                => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',
            'loader'              => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',
            'footer_gateway_img'  => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',
            'bg_image'            => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',
            'breadcrumb'          => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',
            'image1'              => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',
            'image2'              => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',
            'image3'              => 'nullable|file|image|mimes:jpeg,png,jpg,gi,webp',



            'title1'              => 'nullable|string|max:255',
            'title2'              => 'nullable|string|max:255',
            'title3'              => 'nullable|string|max:255',
            'title4'              => 'nullable|string|max:255',
            'title5'              => 'nullable|string|max:255',
            'title6'              => 'nullable|string|max:255',
            'title7'              => 'nullable|string|max:255',
            'title8'              => 'nullable|string|max:255',

            'sub_title1'              => 'nullable|string|max:255',
            'sub_title2'              => 'nullable|string|max:255',
            'sub_title3'              => 'nullable|string|max:255',
            'sub_title4'              => 'nullable|string|max:255',
            'sub_title5'              => 'nullable|string|max:255',
            'sub_title6'              => 'nullable|string|max:255',
            'sub_title7'              => 'nullable|string|max:255',
            'sub_title8'              => 'nullable|string|max:255',


            'is_section1'              => 'nullable',
            'is_section2'              => 'nullable',
            'is_section3'              => 'nullable',
            'is_section4'              => 'nullable',
            'is_section5'              => 'nullable',
            'is_section6'              => 'nullable',
            'is_section7'              => 'nullable',
            'is_section8'              => 'nullable',


            'flash_sales_title'              => 'nullable',
            'flash_sales_start_date'              => 'nullable',
            'flash_sales_end_date'              => 'nullable',
            'is_flash'              => 'nullable',
            


            'meta_author'         => 'nullable|string|max:255',
            'meta_title'          => 'nullable|string|max:255',
            'meta_keywords'       => 'nullable|string|max:500',
            'meta_description'    => 'nullable|string|max:1000',

            'info1'               => 'nullable',
            'info2'               => 'nullable',
            'info3'               => 'nullable',
            'info4'               => 'nullable',


            'mail_transport'      => 'nullable|string|max:255',
            'mail_host'           => 'nullable|string|max:255',
            'mail_port'           => 'nullable|integer',
            'mail_username'       => 'nullable|string|max:255',
            'mail_password'       => 'nullable|string|max:255',
            'mail_encryption'     => 'nullable|string|max:255',
            'mail_from'           => 'nullable|string|max:255',
            'mail_from_name'      => 'nullable|string|max:255',
            'smtp_check'          => 'nullable|boolean',
     
            'recaptcha_site_key' => 'nullable|string|max:500',
            'recaptcha_secret_key'=> 'nullable|string|max:500',
            'is_recaptcha'        => 'nullable|boolean',


            'google_analytic_id' => 'nullable|string|max:255',
            'facebook_analytic_id'=> 'nullable|string|max:255',


            'facebook_client_id' => 'nullable|string|max:255',
            'facebook_client_secret' => 'nullable|string|max:255',
            'facebook_redirect'   => 'nullable|string|max:255',
            'is_facebook'         => 'nullable|boolean',

            'google_client_id'    => 'nullable|string|max:255',
            'google_client_secret'=> 'nullable|string|max:255',
            'google_redirect'     => 'nullable|string|max:255',
            'is_google'           => 'nullable|boolean',

            
            'custom_css'          => 'nullable|string|max:5000',
            'custom_js_header'    => 'nullable|string|max:5000',
            'custom_js_body'      => 'nullable|string|max:5000',
            'custom_js_footer'    => 'nullable|string|max:5000',
            'custom_html_header'  => 'nullable|string|max:5000',
            'custom_html_body'    => 'nullable|string|max:5000',
            'custom_html_footer'  => 'nullable|string|max:5000',

            'process_title' => 'nullable|string|max:255',
            'process_sub_title' => 'nullable|string|max:255',
            'process_item' => ['sometimes', 'array', 'min:1'], 
            'process_item.*.icon' => ['required', 'string', 'max:255'],
            'process_item.*.title' => ['required', 'string', 'max:255'],
            'process_item.*.content' => ['required', 'string', 'max:1000'],

        ];
    }

  
}