<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* themes/custom/qultural/templates/page.html.twig */
class __TwigTemplate_86ba00f8ad2bda14fc0c5eafecad69ca extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "


<!-- Top Bar -->
<div class=\"top-bar\">
  <span class=\"top-bar-date\">Martes, 16 de junio de 2026 · Armenia, Quindío</span>
  <div class=\"top-bar-links\">
    <a href=\"#\">Ediciones anteriores</a>
    <a href=\"#\">Contacto</a>
    <a href=\"#\">ES / EN</a>
  </div>
</div>

<!-- Masthead -->
<header class=\"masthead\">
  <div class=\"masthead-inner\">
    <div class=\"masthead-side left\">
      <strong>El periódico del</strong>
      Paisaje Cultural Cafetero
    </div>
    <div class=\"masthead-logo\">
      <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/146a47779-7aa8-4407-b53c-f70d62853af9.png\" alt=\"Qultural\">
    </div>
    <div class=\"masthead-side right\">
      <strong>Edición 1</strong>
      Junio 2026 · Gratuita
    </div>
  </div>
</header>

<!-- Navigation -->
<nav>
  <div class=\"nav-container\">
    <button class=\"menu-toggle\" id=\"menuToggle\" aria-label=\"Menu\">
      <span></span><span></span><span></span>
    </button>
    <ul class=\"nav-links\" id=\"navLinks\">
      <li><a href=\"#portada\">Portada</a></li>
      <li><a href=\"#secciones\">Secciones</a></li>
      <li><a href=\"#edicion\">Edición</a></li>
      <li><a href=\"#noticias\">Noticias</a></li>
      <li><a href=\"#nosotros\">Nosotros</a></li>
      <li><a href=\"#aliados\">Aliados</a></li>
      <li><a href=\"#contacto\" class=\"nav-cta\">Suscríbete</a></li>
    </ul>
  </div>
</nav>


<!-- Hero -->
<section class=\"hero\" id=\"portada\">
  <div class=\"hero-bg\">
    <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/1629167fd-606b-4e5f-b988-5fe49c244f16.png\" alt=\"Paisaje Cultural Cafetero\">
  </div>
  <div class=\"hero-content\">
    <div class=\"hero-edition-tag\">
      <span class=\"dot\"></span>
      <span>Edición 1 · Junio 2026 · Deporte · Identidad · Territorio</span>
    </div>
    <h1>El deporte también construye <em>identidad cultural</em> en el Quindío</h1>
    <p class=\"hero-sub\">Las escuelas deportivas, los procesos de formación, las ligas regionales y los escenarios comunitarios están transformando el deporte en una herramienta de desarrollo social y cultural para el departamento.</p>
    <div class=\"hero-actions\">
      <a href=\"#edicion\" class=\"btn btn-primary\">Leer edición actual →</a>
      <a href=\"#secciones\" class=\"btn btn-outline\">Explorar secciones</a>
    </div>
    <div class=\"hero-stats\">
      <div>
        <div class=\"hero-stat-num\">3.000</div>
        <div class=\"hero-stat-label\">Ejemplares quincenales</div>
      </div>
      <div>
        <div class=\"hero-stat-num\">12</div>
        <div class=\"hero-stat-label\">Municipios del Quindío</div>
      </div>
      <div>
        <div class=\"hero-stat-num\">7</div>
        <div class=\"hero-stat-label\">Secciones culturales</div>
      </div>
      <div>
        <div class=\"hero-stat-num\">10</div>
        <div class=\"hero-stat-label\">Medallas nacionales</div>
      </div>
    </div>
  </div>
</section>

";
        // line 87
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 87), "html", null, true);
        yield "

<!-- Editorial Section -->
<section id=\"secciones\" style=\"padding-bottom: 0;\">
  <div class=\"container\">
    <div class=\"editorial-grid fade-in\">
      <div class=\"editorial-main\">
        <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/13234cd07-0c7e-4f2e-a1ad-a1f19aff5f10.png\" alt=\"Patinaje quindiano\">
        <div class=\"tag\">Deportiva · Talento Quindiano</div>
        <h2>El renacer del <em>patinaje quindiano</em>: 10 medallas en el Nacional de Transición</h2>
        <p>El Quindío se ubica entre las ligas más destacadas del país gracias al fortalecimiento de sus procesos formativos y a la renovación de infraestructura especializada. En el reciente Torneo Nacional de Transición realizado en Armenia, nuestros deportistas obtuvieron diez medallas, demostrando que el trabajo constante y el apoyo institucional están dando grandes resultados.</p>
        <p><em>\"Tenemos una generación comprometida, talentosa y con sueños grandes. El patinaje es hoy un orgullo para nuestra región.\"</em> — Lina Marcela Rojas, Entrenadora Liga de Patinaje del Quindío</p>
        <div class=\"byline\">Por Redacción Qultural · 16 de junio de 2026 · 5 min de lectura</div>
      </div>
      <div class=\"editorial-sidebar\">
        <div class=\"sidebar-item\">
          <div class=\"tag\">Formación Deportiva</div>
          <h3>Nace una nueva generación de campeones</h3>
          <p>La Escuela de Fútbol de Salón Caciques del Quindío inició procesos de formación en cinco municipios con una proyección cercana a 500 niños y niñas vinculados.</p>
        </div>
        <div class=\"sidebar-item\">
          <div class=\"tag\">Voces que inspiran</div>
          <h3>\"El atletismo me ha enseñado que con disciplina y amor por lo que hacemos, todo es posible\"</h3>
          <p>Juan Sebastián Rincón representa al Quindío con orgullo en competencias nacionales.</p>
        </div>
        <div class=\"sidebar-item\">
          <div class=\"tag\">Nuestra fórmula del éxito</div>
          <h3>Talento + Formación + Infraestructura</h3>
          <p>Entrenadores calificados, talento formativo, competencias de alto nivel, infraestructura especializada y apoyo institucional.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Secciones Grid -->
<section style=\"padding-top: 3rem; background: var(--paper-warm);\">
  <div class=\"container\">
    <div class=\"section-header fade-in\">
      <span class=\"section-label\">Nuestras secciones</span>
      <h2 class=\"section-title\">Siete miradas sobre <em>nuestra cultura</em></h2>
      <p class=\"section-desc\">Cada sección de Qultural tiene su propia identidad visual, representando la diversidad del quehacer cultural quindiano.</p>
    </div>
  </div>
  <div class=\"container\" style=\"max-width: 1400px;\">
    <div class=\"secciones-grid fade-in\">
      <div class=\"seccion-card\">
        <div class=\"seccion-logo\">
          <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/13234cd07-0c7e-4f2e-a1ad-a1f19aff5f10.png\" alt=\"Qultural Deportiva\">
        </div>
        <h3>Deportiva</h3>
        <p>Movimiento · Identidad · Territorio. Exploramos cómo el deporte transforma vidas, fortalece comunidades y proyecta al Quindío como territorio de talento, disciplina y pasión.</p>
        <a href=\"#\" class=\"seccion-link\">Explorar sección →</a>
      </div>
      <div class=\"seccion-card\">
        <div class=\"seccion-logo\">
          <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/1a943079b-d937-4261-aaad-32774fcde72a.png\" alt=\"Qultural Teatro\">
        </div>
        <h3>Teatro</h3>
        <p>Escena · Emoción · Encuentro. El teatro es el lugar donde nos miramos y nos transformamos como comunidad.</p>
        <a href=\"#\" class=\"seccion-link\">Explorar sección →</a>
      </div>
      <div class=\"seccion-card\">
        <div class=\"seccion-logo\">
          <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/17723a400-63e3-46b0-a400-c2e7ad82a236.png\" alt=\"Qultural Música\">
        </div>
        <h3>Música</h3>
        <p>Sonidos que nacen de nuestra tierra. La música quindiana como expresión viva de identidad, memoria y celebración.</p>
        <a href=\"#\" class=\"seccion-link\">Explorar sección →</a>
      </div>
      <div class=\"seccion-card\">
        <div class=\"seccion-logo\">
          <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/1b5043a4c-4938-4553-9eb8-5ab76c924c6a.png\" alt=\"Qultural Danza\">
        </div>
        <h3>Danza</h3>
        <p>El cuerpo en movimiento cuenta historias. Danzas tradicionales y contemporáneas que preservan nuestra memoria cultural.</p>
        <a href=\"#\" class=\"seccion-link\">Explorar sección →</a>
      </div>
      <div class=\"seccion-card\">
        <div class=\"seccion-logo\">
          <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/1bbe16108-5037-4ec3-8c5c-7dfeb4f08b23.png\" alt=\"Qultural Gastronomía\">
        </div>
        <h3>Gastronomía</h3>
        <p>Sabores · Origen · Tradición. La cocina quindiana se reinventa sin perder sus raíces. Ingredientes locales, recetas tradicionales y creatividad.</p>
        <a href=\"#\" class=\"seccion-link\">Explorar sección →</a>
      </div>
      <div class=\"seccion-card\">
        <div class=\"seccion-logo\" style=\"font-size: 2.5rem; font-family: 'Playfair Display', serif; font-weight: 900; color: var(--ink);\"></div>
        <h3>Audiovisual</h3>
        <p>Historias contadas a través de la imagen en movimiento. Cine, documental y producción audiovisual desde el Quindío para el mundo.</p>
        <a href=\"#\" class=\"seccion-link\">Explorar sección →</a>
      </div>
      <div class=\"seccion-card\">
        <div class=\"seccion-logo\" style=\"font-size: 2.5rem; font-family: 'Playfair Display', serif; font-weight: 900; color: var(--ink);\">🌿</div>
        <h3>Turismo</h3>
        <p>Viajar por el Quindío es descubrir la esencia de nuestra cultura, naturaleza y gente. Rutas, pueblos y experiencias auténticas.</p>
        <a href=\"#\" class=\"seccion-link\">Explorar sección →</a>
      </div>
      <div class=\"seccion-card\" style=\"background: var(--ink); color: var(--paper);\">
        <div class=\"seccion-logo\" style=\"font-size: 2.5rem;\">✦</div>
        <h3 style=\"color: var(--paper);\">Todas las secciones</h3>
        <p style=\"color: rgba(250,248,244,0.7);\">Descubre el archivo completo de Qultural con todas nuestras ediciones y contenidos.</p>
        <a href=\"#\" class=\"seccion-link\" style=\"color: var(--gold-light);\">Ver archivo completo →</a>
      </div>
    </div>
  </div>
</section>

<!-- Featured Edition -->
<section class=\"featured-edition\" id=\"edicion\">
  <div class=\"container\">
    <div class=\"edition-grid\">
      <div class=\"edition-content fade-in\">
        <span class=\"section-label\">Edición actual</span>
        <h2>Junio 2026: <em>Deporte, cultura y territorio</em></h2>
        <p>Exploramos cómo el deporte transforma vidas, fortalece comunidades y proyecta al Quindío como un territorio de talento, disciplina y pasión. Una edición que celebra el renacer del patinaje, la riqueza gastronómica y el turismo sostenible.</p>
        <div class=\"edition-highlights\">
          <div class=\"edition-highlight\">
            <span class=\"edition-highlight-num\">01</span>
            <div>
              <h4>El renacer del patinaje quindiano</h4>
              <p>10 medallas en el Torneo Nacional de Transición en Armenia</p>
            </div>
          </div>
          <div class=\"edition-highlight\">
            <span class=\"edition-highlight-num\">02</span>
            <div>
              <h4>Escuela Caciques del Quindío</h4>
              <p>+500 niños y niñas beneficiados en 5 municipios: Armenia, Salento, Circasia, Córdoba y Calarcá</p>
            </div>
          </div>
          <div class=\"edition-highlight\">
            <span class=\"edition-highlight-num\">03</span>
            <div>
              <h4>Salento y el Valle de Cocora</h4>
              <p>Reconocidos entre los paisajes más bellos de América Latina</p>
            </div>
          </div>
          <div class=\"edition-highlight\">
            <span class=\"edition-highlight-num\">04</span>
            <div>
              <h4>Festival Nacional de Teatro</h4>
              <p>Agosto 2026 en Armenia — talento local, nacional e internacional</p>
            </div>
          </div>
        </div>
        <a href=\"#\" class=\"btn btn-primary\">Descargar edición PDF</a>
      </div>
      <div class=\"edition-preview fade-in\">
        <div class=\"edition-mockup\">
          <div class=\"edition-mockup-inner\">
            <div class=\"edition-mockup-header\">
              <div class=\"logo-text\">Q<em>ultural</em></div>
              <p>Edición 1 · Junio 2026 · Deporte · Identidad · Territorio</p>
            </div>
            <div class=\"edition-mockup-body\">
              <div class=\"edition-mockup-img\" style=\"background-image: url('https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/13234cd07-0c7e-4f2e-a1ad-a1f19aff5f10.png');\"></div>
              <div class=\"edition-mockup-text\">
                <h5>El renacer del patinaje quindiano</h5>
                <p>10 medallas en el Torneo Nacional de Transición</p>
              </div>
              <div class=\"edition-mockup-text\">
                <h5>Salento, destino favorito de Colombia</h5>
                <p>El Valle de Cocora reconocido entre los más bellos de Latinoamérica</p>
              </div>
              <div class=\"edition-mockup-text\">
                <h5>Carolina Marín: cocinar para sanar</h5>
                <p>La chef quindiana rescata la cocina ancestral</p>
              </div>
              <div class=\"edition-mockup-text\">
                <h5>Festival Nacional de Teatro del Quindío</h5>
                <p>Agosto 2026 · Armenia</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Quote -->
<section class=\"quote-section\">
  <div class=\"container fade-in\">
    <div class=\"quote-mark\">\"</div>
    <blockquote>El teatro es un acto de resistencia y de amor por nuestra gente. En el Quindío tenemos historias potentes que merecen ser contadas desde el escenario.</blockquote>
    <cite>— <strong>Julian González</strong>, director del grupo Teatro La Mirada</cite>
  </div>
</section>

<!-- News -->
<section id=\"noticias\">
  <div class=\"container\">
    <div class=\"section-header fade-in\">
      <span class=\"section-label\">Historias destacadas</span>
      <h2 class=\"section-title\">Lo que está <em>pasando</em> en el Quindío</h2>
    </div>
    <div class=\"news-grid\">
      <div class=\"news-card featured fade-in\">
        <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/13234cd07-0c7e-4f2e-a1ad-a1f19aff5f10.png\" alt=\"Patinaje\" class=\"news-card-img\">
        <div class=\"news-card-body\">
          <span class=\"news-card-tag\">Deportiva · Talento Quindiano</span>
          <h3>El renacer del patinaje quindiano: 10 medallas en el Nacional de Transición</h3>
          <p>El Quindío se ubica entre las ligas más destacadas del país gracias al fortalecimiento de sus procesos formativos y la renovación de infraestructura especializada. Una nueva generación de campeones emerge con sueños grandes.</p>
          <div class=\"news-card-meta\">16 Jun 2026 · 5 min lectura</div>
        </div>
      </div>
      <div class=\"news-card fade-in\">
        <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/1b5043a4c-4938-4553-9eb8-5ab76c924c6a.png\" alt=\"Salento\" class=\"news-card-img\">
        <div class=\"news-card-body\">
          <span class=\"news-card-tag\">Turismo</span>
          <h3>Salento sigue siendo el destino favorito de Colombia</h3>
          <p>El Valle de Cocora reconocido entre los paisajes más bellos de América Latina.</p>
          <div class=\"news-card-meta\">14 Jun 2026</div>
        </div>
      </div>
      <div class=\"news-card fade-in\">
        <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/1bbe16108-5037-4ec3-8c5c-7dfeb4f08b23.png\" alt=\"Gastronomía\" class=\"news-card-img\">
        <div class=\"news-card-body\">
          <span class=\"news-card-tag\">Gastronomía</span>
          <h3>Carolina Marín: cocinar para sanar y contar historias</h3>
          <p>La chef quindiana rescata la cocina ancestral y promueve el consumo consciente.</p>
          <div class=\"news-card-meta\">12 Jun 2026</div>
        </div>
      </div>
      <div class=\"news-card fade-in\">
        <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/1a943079b-d937-4261-aaad-32774fcde72a.png\" alt=\"Teatro\" class=\"news-card-img\">
        <div class=\"news-card-body\">
          <span class=\"news-card-tag\">Teatro</span>
          <h3>El teatro quindiano conquista nuevos públicos</h3>
          <p>Salas, grupos y festivales mantienen viva la magia del escenario.</p>
          <div class=\"news-card-meta\">10 Jun 2026</div>
        </div>
      </div>
      <div class=\"news-card fade-in\">
        <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/17723a400-63e3-46b0-a400-c2e7ad82a236.png\" alt=\"Café\" class=\"news-card-img\">
        <div class=\"news-card-body\">
          <span class=\"news-card-tag\">Gastronomía</span>
          <h3>El café quindiano, protagonista internacional</h3>
          <p>Nuevos reconocimientos destacan la calidad y sostenibilidad de nuestro café especial.</p>
          <div class=\"news-card-meta\">08 Jun 2026</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- About -->
<section class=\"about-section\" id=\"nosotros\">
  <div class=\"container\">
    <div class=\"about-grid\">
      <div class=\"about-image fade-in\">
        <img src=\"https://image.qwenlm.ai/public_source/10d6c704-e4c0-47bd-b294-a458daf740e2/1b5043a4c-4938-4553-9eb8-5ab76c924c6a.png\" alt=\"Quindío\">
        <div class=\"about-image-badge\">
          <div class=\"num\">2026</div>
          <div class=\"label\">Año de fundación</div>
        </div>
      </div>
      <div class=\"about-content fade-in\">
        <span class=\"section-label\">Sobre Qultural</span>
        <h2>Una plataforma <em>libre</em> para la cultura quindiana</h2>
        <p>Qultural es un periódico impreso y digital que opera en el Quindío, Colombia, como aliado y plataforma gratuita para quienes trabajan el arte, la cultura y el ocio.</p>
        <p>Gestionamos y promovemos iniciativas de expresión cultural tanto dentro como fuera de la región, conectando creadores, comunidades y audiencias a través de siete secciones especializadas. Publicamos una edición gratuita con circulación de 3.000 ejemplares cada quince días.</p>
        <div class=\"about-features\">
          <div class=\"about-feature\">
            <div class=\"about-feature-icon\">📰</div>
            <div>
              <h4>Impreso y digital</h4>
              <p>3.000 ejemplares gratuitos cada quince días</p>
            </div>
          </div>
          <div class=\"about-feature\">
            <div class=\"about-feature-icon\">🌱</div>
            <div>
              <h4>100% regional</h4>
              <p>Contenido creado en y para el Quindío</p>
            </div>
          </div>
          <div class=\"about-feature\">
            <div class=\"about-feature-icon\">🤝</div>
            <div>
              <h4>Plataforma libre</h4>
              <p>Espacio abierto para creadores y gestores</p>
            </div>
          </div>
          <div class=\"about-feature\">
            <div class=\"about-feature-icon\">🎭</div>
            <div>
              <h4>7 secciones</h4>
              <p>Deporte, teatro, música, danza, gastronomía, audiovisual y turismo</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Partnership -->
<section class=\"partnership\" id=\"aliados\">
  <div class=\"container\">
    <div class=\"section-header fade-in\">
      <span class=\"section-label\">Oportunidades</span>
      <h2 class=\"section-title\">Sé parte de <em>Qultural</em></h2>
      <p class=\"section-desc\">Ofrecemos espacios de publicidad, suscripción, colaboración y alianza para la gestión, promoción y desarrollo cultural regional.</p>
    </div>
    <div class=\"partnership-grid\">
      <div class=\"partnership-card fade-in\">
        <div class=\"partnership-icon\">📢</div>
        <h3>Publicidad</h3>
        <p>Posiciona tu marca en el periódico cultural más leído del Quindío. Espacios en impresión y digital con alcance a 3.000 lectores quincenales.</p>
        <a href=\"#contacto\" class=\"card-link\">Conocer tarifas →</a>
      </div>
      <div class=\"partnership-card fade-in\">
        <div class=\"partnership-icon\">📬</div>
        <h3>Suscripción</h3>
        <p>Recibe cada edición en tu puerta. Suscripción gratuita para residentes del Quindío y opciones premium para lectores nacionales e internacionales.</p>
        <a href=\"#contacto\" class=\"card-link\">Suscribirme →</a>
      </div>
      <div class=\"partnership-card fade-in\">
        <div class=\"partnership-icon\">✍️</div>
        <h3>Colaboración</h3>
        <p>¿Eres creador, gestor o periodista cultural? Únete a nuestro equipo de colaboradores y publica tus historias en Qultural.</p>
        <a href=\"#contacto\" class=\"card-link\">Postularme →</a>
      </div>
      <div class=\"partnership-card fade-in\">
        <div class=\"partnership-icon\">🤝</div>
        <h3>Alianzas</h3>
        <p>Construyamos juntos proyectos culturales. Alianzas estratégicas con instituciones, empresas y organizaciones para el desarrollo regional.</p>
        <a href=\"#contacto\" class=\"card-link\">Proponer alianza →</a>
      </div>
      <div class=\"partnership-card fade-in\">
        <div class=\"partnership-icon\"></div>
        <h3>Promoción de eventos</h3>
        <p>Difunde tu evento cultural en nuestras secciones especializadas. Festivales, obras, conciertos, exposiciones y más.</p>
        <a href=\"#contacto\" class=\"card-link\">Publicar evento →</a>
      </div>
      <div class=\"partnership-card fade-in\">
        <div class=\"partnership-icon\">🌎</div>
        <h3>Proyección nacional</h3>
        <p>Llevamos la cultura quindiana más allá de las fronteras del departamento. Proyectos especiales con alcance nacional e internacional.</p>
        <a href=\"#contacto\" class=\"card-link\">Conocer más →</a>
      </div>
    </div>
  </div>
</section>

<!-- Newsletter -->
<section class=\"newsletter\" id=\"contacto\">
  <div class=\"newsletter-inner fade-in\">
    <h2>Recibe la cultura quindiana en tu correo</h2>
    <p>Suscríbete a nuestro boletín y recibe cada edición, noticias destacadas y oportunidades culturales directamente en tu bandeja de entrada.</p>
    <form class=\"newsletter-form\" onsubmit=\"handleSubscribe(event)\">
      <input type=\"email\" placeholder=\"tu@correo.com\" required>
      <button type=\"submit\">Suscribirme</button>
    </form>
    <p style=\"font-size: 0.85rem; opacity: 0.7; margin-top: 1.5rem;\">También puedes escribirnos a <strong>hola@qultural.co</strong></p>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class=\"footer-grid\">
    <div class=\"footer-brand\">
      <div class=\"footer-logo\">Q<em>ultural</em></div>
      <p>El periódico del Paisaje Cultural Cafetero. Una plataforma libre para el arte, la cultura y el ocio en el Quindío, Colombia.</p>
    </div>
    <div class=\"footer-col\">
      <h4>Secciones</h4>
      <ul>
        <li><a href=\"#\">Deportiva</a></li>
        <li><a href=\"#\">Teatro</a></li>
        <li><a href=\"#\">Música</a></li>
        <li><a href=\"#\">Danza</a></li>
        <li><a href=\"#\">Gastronomía</a></li>
        <li><a href=\"#\">Audiovisual</a></li>
        <li><a href=\"#\">Turismo</a></li>
      </ul>
    </div>
    <div class=\"footer-col\">
      <h4>Empresa</h4>
      <ul>
        <li><a href=\"#\">Sobre nosotros</a></li>
        <li><a href=\"#\">Ediciones</a></li>
        <li><a href=\"#\">Aliados</a></li>
        <li><a href=\"#\">Colabora</a></li>
        <li><a href=\"#\">Contacto</a></li>
      </ul>
    </div>
    <div class=\"footer-col\">
      <h4>Contacto</h4>
      <ul>
        <li><a href=\"#\">hola@qultural.co</a></li>
        <li><a href=\"#\">Armenia, Quindío</a></li>
        <li><a href=\"#\">Colombia</a></li>
        <li><a href=\"#\">www.qultural.co</a></li>
      </ul>
    </div>
  </div>
  <div class=\"footer-bottom\">
    <p>© 2026 Qultural. Todos los derechos reservados. El periódico del Paisaje Cultural Cafetero.</p>
    <div class=\"footer-social\">
      <a href=\"#\" aria-label=\"Facebook\">Fb</a>
      <a href=\"#\" aria-label=\"Instagram\">Ig</a>
      <a href=\"#\" aria-label=\"Twitter\">X</a>
      <a href=\"#\" aria-label=\"YouTube\">Yt</a>
    </div>
  </div>
</footer>";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["page"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/qultural/templates/page.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  132 => 87,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/qultural/templates/page.html.twig", "/Applications/MAMP/htdocs/qultural/themes/custom/qultural/templates/page.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = [];
        static $filters = ["escape" => 87];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [],
                ['escape'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
