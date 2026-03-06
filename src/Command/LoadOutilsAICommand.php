<?php

namespace App\Command;

use App\Entity\OutilAI;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:load-outils-ai',
    description: 'Load AI tools into the database',
)]
class LoadOutilsAICommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Check if data already exists
        $existing = $this->entityManager->getRepository(OutilAI::class)->count([]);
        if ($existing > 0) {
            $io->warning('AI tools already exist in the database.');
            if (!$io->confirm('Do you want to continue and add new tools?', false)) {
                return Command::SUCCESS;
            }
        }

        $outils = $this->getOutilsData();

        foreach ($outils as $outilData) {
            $outil = new OutilAI();
            $outil->setNom($outilData['nom']);
            $outil->setLien($outilData['lien']);
            $outil->setDescription($outilData['description'] ?? null);
            $outil->setCategorie($outilData['categorie'] ?? 'Others');
            $outil->setType($outilData['type'] ?? 'Freemium');
            $outil->setLogo($outilData['logo'] ?? null);
            $outil->setPlateforme($outilData['plateforme'] ?? null);

            $this->entityManager->persist($outil);
        }

        $this->entityManager->flush();

        $io->success(sprintf('%d AI tools have been loaded successfully!', count($outils)));

        return Command::SUCCESS;
    }

    private function getOutilsData(): array
    {
        return [
            // Main tools
            [
                'nom' => 'ChatGPT',
                'lien' => 'https://chat.openai.com/',
                'description' => 'AI conversational assistant developed by OpenAI',
                'categorie' => 'AI Chat & Assistant',
                'type' => 'Freemium',
                'plateforme' => 'OpenAI',
            ],
            [
                'nom' => 'Canva AI',
                'lien' => 'https://www.canva.com/',
                'description' => 'Graphic design tool with AI features',
                'categorie' => 'Image Editing',
                'type' => 'Freemium',
                'plateforme' => 'Canva',
            ],
            [
                'nom' => 'DeepL',
                'lien' => 'https://www.deepl.com/',
                'description' => 'Translation service using artificial intelligence',
                'categorie' => 'Translation',
                'type' => 'Freemium',
                'plateforme' => 'DeepL',
            ],
            [
                'nom' => 'Perplexity AI',
                'lien' => 'https://www.perplexity.ai/',
                'description' => 'AI search engine with direct answers',
                'categorie' => 'Search Engine',
                'type' => 'Freemium',
                'plateforme' => 'Perplexity',
            ],
            [
                'nom' => 'ElevenLabs',
                'lien' => 'https://beta.elevenlabs.io/',
                'description' => 'Realistic AI voice generation',
                'categorie' => 'Text-to-Speech (TTS)',
                'type' => 'Freemium',
                'plateforme' => 'ElevenLabs',
            ],
            [
                'nom' => 'Adobe Firefly',
                'lien' => 'https://www.adobe.com/firefly/',
                'description' => 'AI image generator by Adobe',
                'categorie' => 'Image Generators',
                'type' => 'Freemium',
                'plateforme' => 'Adobe',
            ],
            [
                'nom' => 'Stable Diffusion',
                'lien' => 'https://stability.ai/',
                'description' => 'Open-source AI image generation model',
                'categorie' => 'Image Generators',
                'type' => 'Free',
                'plateforme' => 'Stability AI',
            ],
            [
                'nom' => 'Microsoft Copilot',
                'lien' => 'https://www.microsoft.com/en-us/copilot/',
                'description' => 'AI assistant integrated with Microsoft 365',
                'categorie' => 'Personal Assistants',
                'type' => 'Freemium',
                'plateforme' => 'Microsoft',
            ],
            [
                'nom' => 'Notion AI',
                'lien' => 'https://www.notion.so/ai',
                'description' => 'AI assistant for productivity and note-taking',
                'categorie' => 'Productivity',
                'type' => 'Freemium',
                'plateforme' => 'Notion',
            ],
            [
                'nom' => 'Runway ML',
                'lien' => 'https://runwayml.com/',
                'description' => 'Video creation platform with AI',
                'categorie' => 'Video Generators',
                'type' => 'Freemium',
                'plateforme' => 'Runway',
            ],
            // Additional tools from the list
            [
                'nom' => 'DeepSwapFace',
                'lien' => 'https://www.deepswap.ai/',
                'description' => 'Face swap with AI',
                'categorie' => 'Face Swap & DeepFake',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'GPT-5.3 Instant',
                'lien' => 'https://openai.com/index/gpt-5-3-instant/',
                'description' => 'Instant version of GPT-5.3',
                'categorie' => 'AI Chat & Assistant',
                'type' => 'Freemium',
                'plateforme' => 'OpenAI',
            ],
            [
                'nom' => 'Syllaby.io',
                'lien' => 'https://syllaby.io/',
                'description' => 'Video script generation with AI',
                'categorie' => 'Video Generators',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Atomic Mail',
                'lien' => 'https://atomicmail.io/',
                'description' => 'AI assistant for emails',
                'categorie' => 'Email',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Qwen 3.5',
                'lien' => 'https://chat.qwen.ai/',
                'description' => 'AI language model',
                'categorie' => 'AI Chat & Assistant',
                'type' => 'Free',
            ],
            [
                'nom' => 'Gologin Cloud Browser',
                'lien' => 'https://gologin.com/cloud-browser/',
                'description' => 'Cloud browser with AI',
                'categorie' => 'Developer Tools',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Live3D AI Face Swap',
                'lien' => 'https://aiagentstore.ai/ai-agent/live3d-ai-face-swap',
                'description' => 'Real-time 3D face swap',
                'categorie' => 'Face Swap & DeepFake',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'BigIdeasDB',
                'lien' => 'https://bigideasdb.com/',
                'description' => 'Ideas database with AI',
                'categorie' => 'Data & Analysis',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'GPT-5.3-Codex',
                'lien' => 'https://openai.com/ar/index/introducing-gpt-5-3-codex/',
                'description' => 'AI model specialized for code',
                'categorie' => 'Code Assistant',
                'type' => 'Freemium',
                'plateforme' => 'OpenAI',
            ],
            [
                'nom' => 'ChatGPT Translate',
                'lien' => 'https://chat.openai.com/translate',
                'description' => 'Translation service by ChatGPT',
                'categorie' => 'Translation',
                'type' => 'Freemium',
                'plateforme' => 'OpenAI',
            ],
            [
                'nom' => 'Apple Creator Studio',
                'lien' => 'https://creator.apple.com/',
                'description' => 'Apple creation studio with AI',
                'categorie' => 'Logo Creation',
                'type' => 'Freemium',
                'plateforme' => 'Apple',
            ],
            [
                'nom' => 'Imgtovid AI',
                'lien' => 'https://imgtovid.ai/',
                'description' => 'Image to video conversion with AI',
                'categorie' => 'Text-to-video',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Shutterstock',
                'lien' => 'https://www.shutterstock.com/',
                'description' => 'Image bank with AI generation',
                'categorie' => 'Image Generators',
                'type' => 'Paid',
            ],
            [
                'nom' => 'Mockuplabs.ai',
                'lien' => 'https://mockuplabs.ai/',
                'description' => 'Mockup generation with AI',
                'categorie' => 'Websites & Design',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Gemini Personal Intelligence',
                'lien' => 'https://gemini.google.com/',
                'description' => 'Google personal AI assistant',
                'categorie' => 'Personal Assistants',
                'type' => 'Free',
                'plateforme' => 'Google',
            ],
            [
                'nom' => 'AVCLabs Video Blur AI',
                'lien' => 'https://www.avclabs.com/',
                'description' => 'Intelligent video blur with AI',
                'categorie' => 'Video Editing',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'ChatGPT Health',
                'lien' => 'https://chat.openai.com/health',
                'description' => 'Health AI assistant',
                'categorie' => 'Healthcare',
                'type' => 'Freemium',
                'plateforme' => 'OpenAI',
            ],
            [
                'nom' => 'BeautyPlus Image Enhancer',
                'lien' => 'https://www.beautyplus.com/',
                'description' => 'Image enhancement with AI',
                'categorie' => 'Image Editing',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Sketchflow.ai',
                'lien' => 'https://sketchflow.ai/',
                'description' => 'Design generation from sketches',
                'categorie' => 'Websites & Design',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Airbrush',
                'lien' => 'https://airbrush.ai/',
                'description' => 'Photo retouching with AI',
                'categorie' => 'Image Editing',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'PhotoCat Image Extender',
                'lien' => 'https://www.photocat.com/',
                'description' => 'Image extension with AI',
                'categorie' => 'Image Editing',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'AIimageToVideo.pro',
                'lien' => 'https://aiimageto.video/',
                'description' => 'Image to video conversion',
                'categorie' => 'Text-to-video',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Pipedrive',
                'lien' => 'https://www.pipedrive.com/',
                'description' => 'CRM with AI features',
                'categorie' => 'Sales & Conversion',
                'type' => 'Paid',
            ],
            [
                'nom' => 'UX Pilot AI',
                'lien' => 'https://uxpilot.ai/',
                'description' => 'UX optimization with AI',
                'categorie' => 'Websites & Design',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Holo AI',
                'lien' => 'https://holo.ai/',
                'description' => 'Holistic AI platform',
                'categorie' => 'Personal Assistants',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'YouWare',
                'lien' => 'https://youware.cloud/',
                'description' => 'Cloud solutions with AI',
                'categorie' => 'Business',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'AIGNE DocSmith',
                'lien' => 'https://aigne.io/',
                'description' => 'Document generation with AI',
                'categorie' => 'Files & Spreadsheets',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Modelfy 3D',
                'lien' => 'https://modelfy.com/',
                'description' => '3D modeling with AI',
                'categorie' => '3D Model',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Wellows',
                'lien' => 'https://wellows.com/',
                'description' => 'Wellness platform with AI',
                'categorie' => 'Healthcare',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'AI Vector',
                'lien' => 'https://ai-vector.net/',
                'description' => 'Vector generation with AI',
                'categorie' => 'Art',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Gemini 3 Flash',
                'lien' => 'https://gemini.google.com/',
                'description' => 'Fast version of Gemini',
                'categorie' => 'AI Chat & Assistant',
                'type' => 'Free',
                'plateforme' => 'Google',
            ],
            [
                'nom' => 'Aimy Ads',
                'lien' => 'https://aimyads.com/',
                'description' => 'Advertisement generation with AI',
                'categorie' => 'Marketing',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'ClickUp Agents',
                'lien' => 'https://clickup.com/',
                'description' => 'AI agents for project management',
                'categorie' => 'AI Agents',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Rosie AI',
                'lien' => 'https://rosie.ai/',
                'description' => 'Personal AI assistant',
                'categorie' => 'Personal Assistants',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Disco Google',
                'lien' => 'https://disco.gs/',
                'description' => 'Google tools with AI',
                'categorie' => 'Productivity',
                'type' => 'Free',
                'plateforme' => 'Google',
            ],
            [
                'nom' => 'Google Skills',
                'lien' => 'https://skills.google/',
                'description' => 'Google skills training',
                'categorie' => 'Education / Studies',
                'type' => 'Free',
                'plateforme' => 'Google',
            ],
            [
                'nom' => 'Shopify SimGym',
                'lien' => 'https://simgym.co/',
                'description' => 'E-commerce simulation with AI',
                'categorie' => 'E-commerce',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'You.com (YouChat)',
                'lien' => 'https://you.com/',
                'description' => 'Conversational search engine',
                'categorie' => 'Search Engine',
                'type' => 'Free',
            ],
            [
                'nom' => 'Poe (IA multi-modèles)',
                'lien' => 'https://poe.com/',
                'description' => 'Multi-model AI platform',
                'categorie' => 'AI Chat & Assistant',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'PlayPlay AI',
                'lien' => 'https://playplay.com/fr',
                'description' => 'Automated video creation',
                'categorie' => 'Video Generators',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Plus AI',
                'lien' => 'https://plusai.com',
                'description' => 'Automated presentations with AI',
                'categorie' => 'Presentation',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Pollo.ai',
                'lien' => 'https://pollo.ai/',
                'description' => 'Multi-format generation with AI',
                'categorie' => 'Text Generators',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Writesonic',
                'lien' => 'https://writesonic.com/chat',
                'description' => 'Content creation with AI',
                'categorie' => 'Writing & Web SEO',
                'type' => 'Freemium',
            ],
            [
                'nom' => 'Yiaho.com',
                'lien' => 'https://www.yiaho.com',
                'description' => 'Conversational AI chat',
                'categorie' => 'AI Chat & Assistant',
                'type' => 'Free',
            ],
            [
                'nom' => 'Toolnest',
                'lien' => 'https://toolnest.ai/',
                'description' => 'Large directory of AI tools',
                'categorie' => 'AIxploria Selection',
                'type' => 'Free',
            ],
            [
                'nom' => 'AIBARS',
                'lien' => 'https://www.aibars.net/fr',
                'description' => 'Global directory of AI tools',
                'categorie' => 'AIxploria Selection',
                'type' => 'Free',
            ],
        ];
    }
}
