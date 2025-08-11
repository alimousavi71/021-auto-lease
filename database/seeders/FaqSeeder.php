<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $overviewCategory = FaqCategory::where('slug', 'overview')->first();
        $costsCategory = FaqCategory::where('slug', 'costs-and-payments')->first();
        $safetyCategory = FaqCategory::where('slug', 'safety-and-security')->first();

        // Overview FAQs
        if ($overviewCategory) {
            $overviewFaqs = [
                [
                    'question' => 'What is AutoDecar.com?',
                    'answer' => 'AutoDecar.com is a comprehensive automotive platform that provides car listings, dealership services, and automotive information. We connect buyers with sellers and offer a wide range of automotive services.',
                    'order' => 1,
                ],
                [
                    'question' => 'How do I access AutoDecar.com?',
                    'answer' => 'You can access AutoDecar.com through any web browser on your computer, tablet, or mobile device. Simply visit our website and start browsing our extensive collection of vehicles and services.',
                    'order' => 2,
                ],
                [
                    'question' => 'How is AutoDecar content organized?',
                    'answer' => 'Our content is organized into clear categories including vehicle listings, dealership information, financing options, and automotive resources. Each section is designed to help you find exactly what you need quickly and efficiently.',
                    'order' => 3,
                ],
                [
                    'question' => 'What kind of topics can be found on AutoDecar.com?',
                    'answer' => 'AutoDecar.com covers a wide range of automotive topics including car listings, dealership reviews, financing information, maintenance tips, industry news, and much more.',
                    'order' => 4,
                ],
                [
                    'question' => 'How frequently is AutoDecar updated?',
                    'answer' => 'We update our platform regularly with new vehicle listings, updated pricing, and fresh content. Our team works continuously to ensure you have access to the most current and accurate information.',
                    'order' => 5,
                ],
                [
                    'question' => 'What you do....Why do you do?',
                    'answer' => 'We are passionate about connecting people with their perfect vehicles. Our mission is to simplify the car buying and selling process while providing exceptional service and support to our community.',
                    'order' => 6,
                ],
            ];

            foreach ($overviewFaqs as $faq) {
                Faq::create([
                    'faq_category_id' => $overviewCategory->id,
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                    'order' => $faq['order'],
                    'is_active' => true,
                ]);
            }
        }

        // Costs and Payments FAQs
        if ($costsCategory) {
            $costsFaqs = [
                [
                    'question' => 'How do you calculate fees?',
                    'answer' => 'Our fees are calculated based on the type of service and the value of the transaction. We provide transparent pricing with no hidden costs, ensuring you know exactly what you\'re paying for.',
                    'order' => 1,
                ],
                [
                    'question' => 'How do I pay my invoices?',
                    'answer' => 'We accept various payment methods including credit cards, bank transfers, and online payment platforms. All payments are processed securely through our trusted payment partners.',
                    'order' => 2,
                ],
                [
                    'question' => 'Are there opportunities for discounts or promotions?',
                    'answer' => 'Yes, we regularly offer special promotions and discounts to our customers. Be sure to check our website and subscribe to our newsletter to stay updated on the latest offers.',
                    'order' => 3,
                ],
                [
                    'question' => 'Are there any hidden fees not displayed in the pricing table?',
                    'answer' => 'No, we believe in complete transparency. All fees are clearly displayed in our pricing tables, and we will never charge you for anything that isn\'t explicitly stated upfront.',
                    'order' => 4,
                ],
                [
                    'question' => 'What is the refund procedure?',
                    'answer' => 'Our refund process is straightforward. If you\'re not satisfied with our service, contact our customer support team within 30 days of your purchase, and we\'ll process your refund according to our terms.',
                    'order' => 5,
                ],
                [
                    'question' => 'Is there financial or accounting support?',
                    'answer' => 'Yes, we provide comprehensive financial and accounting support to help you manage your automotive transactions. Our team can assist with documentation, tax considerations, and financial planning.',
                    'order' => 6,
                ],
            ];

            foreach ($costsFaqs as $faq) {
                Faq::create([
                    'faq_category_id' => $costsCategory->id,
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                    'order' => $faq['order'],
                    'is_active' => true,
                ]);
            }
        }

        // Safety and Security FAQs
        if ($safetyCategory) {
            $safetyFaqs = [
                [
                    'question' => 'What languages does your service support?',
                    'answer' => 'We currently support English as our primary language, with plans to expand to additional languages in the future to better serve our diverse customer base.',
                    'order' => 1,
                ],
                [
                    'question' => 'How do I integrate your service into my system?',
                    'answer' => 'We provide comprehensive API documentation and integration support to help you seamlessly integrate our services into your existing systems. Our technical team is available to assist with the integration process.',
                    'order' => 2,
                ],
                [
                    'question' => 'What are the safety features of your system?',
                    'answer' => 'Our system includes multiple layers of security including SSL encryption, secure payment processing, data protection measures, and regular security audits to ensure your information remains safe.',
                    'order' => 3,
                ],
                [
                    'question' => 'How can I request new features?',
                    'answer' => 'We welcome feature requests from our users. You can submit your suggestions through our contact form, and our development team will review and consider them for future updates.',
                    'order' => 4,
                ],
                [
                    'question' => 'Is my data protected?',
                    'answer' => 'Absolutely. We take data protection seriously and implement industry-standard security measures to protect your personal and financial information. Your privacy is our top priority.',
                    'order' => 5,
                ],
                [
                    'question' => 'How do I report a technical issue?',
                    'answer' => 'If you encounter any technical issues, please contact our support team immediately. You can reach us through our contact form, email, or phone, and we\'ll work to resolve the issue as quickly as possible.',
                    'order' => 6,
                ],
            ];

            foreach ($safetyFaqs as $faq) {
                Faq::create([
                    'faq_category_id' => $safetyCategory->id,
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                    'order' => $faq['order'],
                    'is_active' => true,
                ]);
            }
        }
    }
}
