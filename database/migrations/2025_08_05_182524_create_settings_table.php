<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('system_name', 100);
            $table->string('email', 100)->nullable();
            $table->string('extra_email', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('extra_phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('opening_hr', 50)->nullable();
            $table->string('work_hours', 50)->nullable();
            $table->string('footer_copyright', 100)->nullable();
            $table->string('facebook', 100)->nullable();
            $table->string('twitter', 100)->nullable();
            $table->string('linkedin', 100)->nullable();
            $table->string('instagram', 100)->nullable();
            $table->string('youtube', 100)->nullable();
            $table->string('tiktok', 100)->nullable();
            $table->string('yelp', 100)->nullable();
            $table->string('favicon', 100)->nullable();
            $table->string('logo', 100)->nullable();
            $table->string('loader', 100)->nullable();
            $table->string('footer_gateway_img', 100)->nullable();
            $table->string('bg_image', 100)->nullable();
            $table->string('breadcrumb', 100)->nullable();
            $table->string('image1', 100)->nullable();
            $table->string('image2', 100)->nullable();
            $table->string('image3', 100)->nullable();
            $table->string('meta_author', 100)->nullable();
            $table->string('meta_title', 100)->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('info1')->nullable();
            $table->text('info2')->nullable();
            $table->text('info3')->nullable();
            $table->text('info4')->nullable();
            $table->string('title1', 100)->nullable();
            $table->string('title2', 100)->nullable();
            $table->string('title3', 100)->nullable();
            $table->string('title4', 100)->nullable();
            $table->string('title5', 100)->nullable();
            $table->string('title6', 100)->nullable();
            $table->string('title7', 100)->nullable();
            $table->string('title8', 100)->nullable();
            $table->string('sub_title1', 100)->nullable();
            $table->string('sub_title2', 100)->nullable();
            $table->string('sub_title3', 100)->nullable();
            $table->string('sub_title4', 100)->nullable();
            $table->string('sub_title5', 100)->nullable();
            $table->string('sub_title6', 100)->nullable();
            $table->string('sub_title7', 100)->nullable();
            $table->string('sub_title8', 100)->nullable();
            $table->boolean('is_section1')->default(0);
            $table->boolean('is_section2')->default(0);
            $table->boolean('is_section3')->default(0);
            $table->boolean('is_section4')->default(0);
            $table->boolean('is_section5')->default(0);
            $table->boolean('is_section6')->default(0);
            $table->boolean('is_section7')->default(0);
            $table->boolean('is_section8')->default(0);
            $table->string('mail_transport', 50)->nullable();
            $table->string('mail_host', 100)->nullable();
            $table->string('mail_port', 10)->nullable();
            $table->string('mail_username', 100)->nullable();
            $table->string('mail_password', 100)->nullable();
            $table->string('mail_encryption', 10)->nullable();
            $table->string('mail_from', 100)->nullable();
            $table->string('mail_from_name', 100)->nullable();
            $table->boolean('smtp_check')->default(0);
            $table->string('recaptcha_site_key', 100)->nullable();
            $table->string('recaptcha_secret_key', 100)->nullable();
            $table->boolean('is_recaptcha')->default(0);
            $table->string('google_analytic_id', 50)->nullable();
            $table->string('facebook_analytic_id', 50)->nullable();
            $table->string('facebook_client_id', 100)->nullable();
            $table->string('facebook_client_secret', 100)->nullable();
            $table->string('facebook_redirect', 100)->nullable();
            $table->boolean('is_facebook')->default(0);
            $table->string('google_client_id', 100)->nullable();
            $table->string('google_client_secret', 100)->nullable();
            $table->string('google_redirect', 100)->nullable();
            $table->boolean('is_google')->default(0);
            $table->text('custom_css')->nullable();
            $table->text('custom_js_header')->nullable();
            $table->text('custom_js_body')->nullable();
            $table->text('custom_js_footer')->nullable();
            $table->text('custom_html_header')->nullable();
            $table->text('custom_html_body')->nullable();
            $table->text('custom_html_footer')->nullable();
            
            $table->string('process_title', 100)->nullable();
            $table->string('process_sub_title', 100)->nullable();
            $table->json('process_item')->nullable();


            $table->text('flash_sales_title')->nullable();
            $table->date('flash_sales_start_date')->nullable();
            $table->date('flash_sales_end_date')->nullable();
            $table->tinyInteger('is_flash')->default(0)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
}