<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample pages
        $pages = [
            [
                'name' => 'About Us',
                'slug' => 'about-us',
                'content' => '<h2>About 021 Auto Leasing</h2><p>Welcome to 021 Auto Leasing, your trusted partner in automotive financing and leasing solutions. We specialize in providing flexible and affordable leasing options for individuals and businesses across the region.</p><p>With years of experience in the automotive industry, our team of experts is dedicated to helping you find the perfect vehicle that fits your needs and budget. We offer competitive rates, transparent terms, and exceptional customer service.</p><h3>Our Mission</h3><p>To provide accessible and reliable auto leasing solutions that empower our customers to drive their dreams while maintaining financial flexibility.</p>',
                'page_title' => 'About Us - 021 Auto Leasing',
                'meta_description' => 'Learn about 021 Auto Leasing, your trusted partner in automotive financing and leasing solutions. Discover our mission and commitment to customer satisfaction.',
                'meta_keywords' => 'auto leasing, car leasing, vehicle financing, 021 auto leasing, about us',
                'is_active' => true,
            ],
            [
                'name' => 'Contact Us',
                'slug' => 'contact-us',
                'content' => '<h2>Contact 021 Auto Leasing</h2><p>We\'re here to help you with all your auto leasing needs. Get in touch with us through any of the following methods:</p><h3>Get in Touch</h3><ul><li><strong>Phone:</strong> +1 (555) 123-4567</li><li><strong>Email:</strong> info@021autoleasing.com</li><li><strong>Address:</strong> 123 Auto Drive, City, State 12345</li></ul><h3>Business Hours</h3><p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>',
                'page_title' => 'Contact Us - 021 Auto Leasing',
                'meta_description' => 'Contact 021 Auto Leasing for all your auto leasing needs. Find our phone, email, address, and business hours.',
                'meta_keywords' => 'contact, auto leasing contact, car leasing contact, 021 auto leasing contact',
                'is_active' => true,
            ],
            [
                'name' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => '<h2>Privacy Policy</h2><p>At 021 Auto Leasing, we are committed to protecting your privacy and ensuring the security of your personal information. This privacy policy explains how we collect, use, and safeguard your data.</p><h3>Information We Collect</h3><p>We collect information that you provide directly to us, such as when you apply for a lease, contact us, or visit our website.</p><h3>How We Use Your Information</h3><p>We use the information we collect to process your lease applications, provide customer service, and improve our services.</p>',
                'page_title' => 'Privacy Policy - 021 Auto Leasing',
                'meta_description' => 'Read our privacy policy to understand how 021 Auto Leasing collects, uses, and protects your personal information.',
                'meta_keywords' => 'privacy policy, data protection, personal information, 021 auto leasing privacy',
                'is_active' => true,
            ],
            [
                'name' => 'Terms of Service',
                'slug' => 'terms-of-service',
                'content' => '<h2>Terms of Service</h2><p>By using our services, you agree to these terms and conditions. Please read them carefully before proceeding with any lease application or service.</p><h3>Service Terms</h3><p>Our auto leasing services are subject to credit approval and availability. All terms and conditions are clearly outlined in your lease agreement.</p><h3>User Responsibilities</h3><p>Users are responsible for providing accurate information and maintaining their lease obligations as outlined in their agreements.</p>',
                'page_title' => 'Terms of Service - 021 Auto Leasing',
                'meta_description' => 'Review the terms of service for 021 Auto Leasing. Understand your rights and responsibilities when using our auto leasing services.',
                'meta_keywords' => 'terms of service, lease terms, auto leasing terms, 021 auto leasing terms',
                'is_active' => true,
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }

        // Create additional random pages using factory
        Page::factory(5)->create();
    }
}
