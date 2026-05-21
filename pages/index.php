<!DOCTYPE html>
<?php 
    // Heurística de IHC: Controle do usuário. Define o idioma padrão ou o selecionado via URL
    $lang = (isset($_GET['lang']) && $_GET['lang'] === 'en') ? 'en' : 'pt-br';

    // Carrega o arquivo de tradução correspondente
    $json_file = ($lang === 'en') ? '../lang/en.json' : '../lang/pt-br.json';
    $data = json_decode(file_get_contents($json_file));
    $title = $data->hero->name . " | " . $data->hero->subtitle;

    // ==========================================
    // SIMULAÇÃO DO BANCO DE DADOS COMPLETO
    // ==========================================
    $projetos_bd = [
        // Versões em PT-BR (Código sem hífen, igual ao ID)
        ['id' => 1, 'titulo' => 'TalentFlow', 'descricao' => 'Plataforma para otimização de processos de RH e recrutamento para vagas de emprego...', 'codigo' => '1', 'img_destaque' => 'https://preview.redd.it/for-all-you-ninetales-fans-ninetales-male-alolan-ninetales-v0-s4fdgl20eit71.jpg?width=1080&crop=smart&auto=webp&s=f10eb27c2f49dbac99afb105237f722374a5e559'],
        ['id' => 2, 'titulo' => 'SavingPets', 'descricao' => 'Sistema gerenciador de pós-adoção de animais para a ONG AAANO...', 'codigo' => '2', 'img_destaque' => 'https://preview.redd.it/for-all-you-ninetales-fans-ninetales-male-alolan-ninetales-v0-s4fdgl20eit71.jpg?width=1080&crop=smart&auto=webp&s=f10eb27c2f49dbac99afb105237f722374a5e559'],
        ['id' => 3, 'titulo' => 'Agede', 'descricao' => 'Assistente de inteligência artificial especializada em dengue...', 'codigo' => '3', 'img_destaque' => 'https://preview.redd.it/for-all-you-ninetales-fans-ninetales-male-alolan-ninetales-v0-s4fdgl20eit71.jpg?width=1080&crop=smart&auto=webp&s=f10eb27c2f49dbac99afb105237f722374a5e559'],
        
        // Versões em EN (Código composto: id_pt - id_en)
        ['id' => 4, 'titulo' => 'TalentFlow', 'descricao' => 'Platform for optimization of HR processes and job recruitment...', 'codigo' => '1-4', 'img_destaque' => 'https://preview.redd.it/for-all-you-ninetales-fans-ninetales-male-alolan-ninetales-v0-s4fdgl20eit71.jpg?width=1080&crop=smart&auto=webp&s=f10eb27c2f49dbac99afb105237f722374a5e559'],
        ['id' => 5, 'titulo' => 'SavingPets', 'descricao' => 'Animal post-adoption management system for the NGO AAANO...', 'codigo' => '2-5', 'img_destaque' => 'https://preview.redd.it/for-all-you-ninetales-fans-ninetales-male-alolan-ninetales-v0-s4fdgl20eit71.jpg?width=1080&crop=smart&auto=webp&s=f10eb27c2f49dbac99afb105237f722374a5e559'],
        ['id' => 6, 'titulo' => 'Agede', 'descricao' => 'AI assistant specialized in dengue data gathering and API integration...', 'codigo' => '3-6', 'img_destaque' => 'https://preview.redd.it/for-all-you-ninetales-fans-ninetales-male-alolan-ninetales-v0-s4fdgl20eit71.jpg?width=1080&crop=smart&auto=webp&s=f10eb27c2f49dbac99afb105237f722374a5e559']
    ];

    $tecnologias_bd = [
        ['id' => 1, 'nome' => "pt-br: 'PHP', en: 'PHP'"],
        ['id' => 2, 'nome' => "pt-br: 'Orientação a Objetos', en: 'Object Orientation'"],
        ['id' => 3, 'nome' => "pt-br: 'Metodologia SCRUM', en: 'SCRUM Methodology'"],
        ['id' => 4, 'nome' => "pt-br: 'Desenvolvimento Web', en: 'Web Development'"]
    ];

    // ==========================================
    // LÓGICA DE FILTRAGEM (IHC / UX Back-end)
    // ==========================================
    
    // 1. Filtrar Projetos baseado no idioma selecionado
    $projetos_filtrados = [];
    foreach ($projetos_bd as $proj) {
        $contem_hifen = (strpos($proj['codigo'], '-') !== false);
        if (($lang === 'en' && $contem_hifen) || ($lang === 'pt-br' && !$contem_hifen)) {
            $projetos_filtrados[] = $proj;
        }
    }

    // 2. Função para parsear a string da tabela tecnologias baseada no idioma atual
    function extrairNomeTecnologia($string_tecnologia, $idioma_atual) {
        $pattern = ($idioma_atual === 'en') ? "/en:\s*'([^']+)'/" : "/pt-br:\s*'([^']+)'/";
        if (preg_match($pattern, $string_tecnologia, $matches)) {
            return $matches[1];
        }
        return $string_tecnologia; // Fallback caso a formatação falhe
    }
?>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles/styles.css">
    <title><?php echo $title; ?></title>
</head>
<body>
    
    <header>
        <nav class="navbar navbar-expand-lg sticky-top custom-navbar position-relative">
            <div class="container nav-container">
                <a class="navbar-brand text-light fw-bold" href="#"><?php echo $data->hero->name; ?></a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="navbar-nav ms-auto align-items-center">
                        <a class="nav-link" href="#projetos"><span class="nav-span"><?php echo $data->nav->projects; ?></span></a>
                        <a class="nav-link" href="#sobre-habilidades"><span class="nav-span"><?php echo $data->nav->about; ?></span></a>
                        <a class="nav-link" href="#contatos"><span class="nav-span"><?php echo $data->nav->contact; ?></span></a>
                        
                        <div class="lang-switcher ms-lg-3">
                            <a href="?lang=pt" class="lang-btn <?php echo $lang === 'pt-br' ? 'active' : ''; ?>">PT</a>
                            <span class="text-secondary mx-1">|</span>
                            <a href="?lang=en" class="lang-btn <?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section id="projetos" class="py-5">
            <div class="container">
                <h2 class="text-center text-light mb-4"><?php echo $data->sections->projects_title; ?></h2>
                
                <div id="projetosCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php if (empty($projetos_filtrados)): ?>
                            <div class="carousel-item active">
                                <div class="project-placeholder d-flex align-items-center justify-content-center">
                                    <h3 class="text-light">Nenhum projeto encontrado para este idioma.</h3>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($projetos_filtrados as $index => $projeto): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <img src="<?php echo $projeto['img_destaque']; ?>" class="d-block w-100 carousel-img" alt="<?php echo $projeto['titulo']; ?>">
                                    <div class="carousel-caption d-none d-md-block carousel-bg">
                                        <h5><?php echo $projeto['titulo']; ?></h5>
                                        <p><?php echo $projeto['descricao']; ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#projetosCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#projetosCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>

        <section id="sobre-habilidades" class="py-5 bg-darker">
            <div class="container">
                <div class="row g-5">
                    <article class="col-md-6">
                        <h2 class="text-light mb-4"><?php echo $data->sections->about_title; ?></h2>
                        <p class="text-secondary lh-lg"><?php echo $data->about->content; ?></p>
                    </article>

                    <article class="col-md-6">
                        <h2 class="text-light mb-4"><?php echo $data->sections->skills_title; ?></h2>
                        <div class="skills-container d-flex flex-wrap gap-2">
                            <?php foreach ($tecnologias_bd as $tec): ?>
                                <span class="badge bg-primary p-2 fs-6">
                                    <?php echo extrairNomeTecnologia($tec['nome'], $lang); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="contatos" class="py-5 text-center">
            <div class="container">
                <h2 class="text-light mb-4"><?php echo $data->sections->contact_title; ?></h2>
                <div class="d-flex justify-content-center gap-4 flex-wrap">
                    <a href="mailto:<?php echo $data->contact->email; ?>" class="btn btn-outline-light btn-lg">Email</a>
                    <a href="https://<?php echo $data->contact->linkedin; ?>" target="_blank" class="btn btn-outline-light btn-lg">LinkedIn</a>
                    <a href="https://<?php echo $data->contact->github; ?>" target="_blank" class="btn btn-outline-light btn-lg">GitHub</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-4 text-center">
        <div class="container border-top border-secondary pt-4">
            <p class="text-secondary mb-0"><?php echo $data->footer->copyright; ?></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>