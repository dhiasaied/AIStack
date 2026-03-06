<?php

namespace App\Controller;

use App\Entity\OutilAI;
use App\Repository\OutilAIRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(Request $request, OutilAIRepository $outilAIRepository): Response
    {
        $typeFilter = $request->query->get('type', 'all');
        $categorieFilter = $request->query->get('categorie');
        
        $criteria = [];
        
        if ($typeFilter !== 'all') {
            $typeMap = [
                'gratuite' => 'Free',
                'freemium' => 'Freemium',
                'payante' => 'Paid',
                'essai' => 'Free Trial',
            ];
            if (isset($typeMap[$typeFilter])) {
                $criteria['type'] = $typeMap[$typeFilter];
            }
        }
        
        if ($categorieFilter) {
            $criteria['categorie'] = $categorieFilter;
        }
        
        $outils = empty($criteria) 
            ? $outilAIRepository->findAll() 
            : $outilAIRepository->findBy($criteria);

        // Popular platforms (examples)
        $plateformes = [
            ['nom' => 'OpenAI', 'logo' => 'https://openai.com/favicon.ico'],
            ['nom' => 'Google', 'logo' => 'https://www.google.com/favicon.ico'],
            ['nom' => 'Microsoft', 'logo' => 'https://www.microsoft.com/favicon.ico'],
            ['nom' => 'Adobe', 'logo' => 'https://www.adobe.com/favicon.ico'],
            ['nom' => 'Canva', 'logo' => 'https://www.canva.com/favicon.ico'],
        ];

        // Best AI tools right now
        $meilleuresIA = $outilAIRepository->findBy([], ['id' => 'DESC'], 12);

        return $this->render('home/index.html.twig', [
            'outils' => $outils,
            'plateformes' => $plateformes,
            'meilleuresIA' => $meilleuresIA,
            'typeFilter' => $typeFilter,
            'categorieFilter' => $categorieFilter,
        ]);
    }

    #[Route('/categories', name: 'app_categories')]
    public function categories(): Response
    {
        $categories = [
            'AI Productivity Tools' => [
                'Email',
                'Education / Studies',
                'ChatGPT Extensions',
                'Files & Spreadsheets',
                'Memory',
                'Search Engine',
                'Presentation',
                'Productivity',
                'Translation',
            ],
            'AI Assistants' => [
                'Legal Assistants',
                'Personal Assistants',
                'AI Chat & Assistant',
                'ChatBots',
            ],
            'AI Video Tools' => [
                'Video Editing',
                'Video Generators',
                'Text-to-video',
            ],
            'AI Text Generators' => [
                'Story Generator',
                'Text Generators',
                'Prompts & Helpers',
                'Writing & Web SEO',
                'Summaries',
            ],
            'AI Art Generators' => [
                'Art',
                'Avatars',
                'Logo Creation',
                'Image Editing',
                'Image Generators',
                '3D Model',
            ],
            'AI Automation' => [
                'AI Agents',
                'Automation',
            ],
            'AI Audio and Music' => [
                'Voice Cloning',
                'Audio Editing',
                'Text-to-Speech (TTS)',
                'Music',
                'Transcription',
            ],
            'AI Business Tools' => [
                'Business',
                'E-commerce',
                'Finance',
                'Marketing',
                'Social Media',
                'Human Resources',
                'SEO',
                'Customer Support',
                'Sales & Conversion',
            ],
            'AI Data and Research' => [
                'Data & Analysis',
                'AI Detection',
                'Research & Science',
            ],
            'AI Code Tools' => [
                'Code Assistant',
                'LLM Models',
                'No Code/Low Code',
                'Developer Tools',
                'Github Projects',
                'Websites & Design',
            ],
            'AI Entertainment' => [
                'Face Swap & DeepFake',
                'Fashion',
                'Unusual',
                'Games',
                'AI Characters',
                'Dating & Relationships',
                'RIP AI',
                'AI Simulation',
                'Travel',
            ],
            'Industry-Specific AI Tools' => [
                'Real Estate / Architecture',
                'Robots & Devices',
                'Healthcare',
                'Assistive Technology',
            ],
            'AI Selections' => [
                'Future Tools',
                'Popular AI',
                'Practical AI',
                'Recent AI',
                'AIxploria Selection',
            ],
            'Extras' => [
                'GPTs List',
                'Hubspot AI Tools',
                'Top 100 AI',
                'Best Discord AI Servers',
                'Best MCP Servers',
            ],
        ];

        return $this->render('home/categories.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/top10', name: 'app_top10')]
    public function top10(OutilAIRepository $outilAIRepository): Response
    {
        $top10 = $outilAIRepository->findBy([], ['id' => 'DESC'], 10);
        return $this->render('home/top10.html.twig', [
            'outils' => $top10,
        ]);
    }

    #[Route('/tutoriels', name: 'app_tutoriels')]
    public function tutoriels(): Response
    {
        return $this->render('home/tutoriels.html.twig');
    }
}
