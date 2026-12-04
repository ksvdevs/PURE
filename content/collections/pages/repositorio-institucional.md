---
id: 2cd468c6-8f21-48bd-ab42-ccd7ecf9f5f6
blueprint: page
title: 'Repositorio Institucional'
texto_bienvenida: Repositorio
author: 06ac68ab-d29f-41e9-9b9a-dd4da3996484
template: home
updated_by: 06ac68ab-d29f-41e9-9b9a-dd4da3996484
updated_at: 1788491197
titulo_pagina: 'Repositorio - VRIN UNAMBA'
template_imagen_fondo:
  code: null
  mode: htmlmixed
block_types:
  -
    id: lkfaos93
    template:
      code: |-
        <!-- Breadcrumb -->
        <nav class="grupos-breadcrumb" aria-label="Migas de pan">
            <ol class="grupos-breadcrumb__list">
                <li class="grupos-breadcrumb__item"><a href="/">Inicio</a></li>
                <li class="grupos-breadcrumb__item" aria-current="page">Repositorio Institucional</li>
            </ol>
        </nav>

        <div class="vrin-container repo-page repo-header-shell">
            <!-- 1. Header de página -->
            <header class="repo-header">
                <div class="repo-header__text">
                    <h1 class="vrin-page-title repo-header__title">Repositorio Institucional</h1>
                    <p class="vrin-page-subtitle repo-header__subtitle">Accede al patrimonio intelectual de la Universidad Nacional Micaela Bastidas de Apurímac: tesis, artículos científicos, proyectos e informes de investigación.</p>
                </div>
                <div class="repo-header__actions">
                    <a class="repo-header-card" href="https://repositorio.unamba.edu.pe" target="_blank" rel="noopener noreferrer">
                        <span class="repo-header-card__icon"><i class="material-icons" aria-hidden="true">account_balance</i></span>
                        <span class="repo-header-card__text">Repositorio<br>Institucional</span>
                    </a>
                    <a class="repo-header-card repo-header-card--solid" href="/lineas-de-investigacion">
                        <span class="repo-header-card__text">Líneas de<br>Investigación</span>
                        <i class="material-icons" aria-hidden="true">arrow_forward</i>
                    </a>
                </div>
            </header>
        </div>

        <div class="vrin-container repo-page">

            <!-- 2. Iniciar Trámite Online -->
            <section class="repo-section" aria-labelledby="repo-tramite-title">
                <p class="repo-kicker">Tramitación en Línea</p>
                <h2 class="repo-title" id="repo-tramite-title">Iniciar Trámite Online</h2>
                <p class="repo-subtitle">Solo con correo electrónico institucional <strong>@unamba.edu.pe</strong> · Todo trámite es virtual</p>
                <div class="repo-tramite-grid">
                    <article class="repo-card repo-tramite-card">
                        <div class="repo-tramite-card__head">
                            <span class="repo-tramite-card__icon repo-tramite-card__icon--blue"><i class="material-icons" aria-hidden="true">co_present</i></span>
                            <div class="repo-tramite-card__meta">
                                <h3 class="repo-tramite-card__name">Docente</h3>
                                <p class="repo-tramite-card__desc">Gestión para docentes ordinarios y contratados</p>
                            </div>
                        </div>
                        <div class="repo-tramite-card__actions">
                            <!-- TODO(cliente): reemplazar href="#" por el enlace real al formulario de inicio de trámite docente -->
                            <a href="#" data-repo-tramite="docente-inicio" class="repo-btn repo-btn--green">Inicio de Trámite</a>
                            <!-- TODO(cliente): reemplazar href="#" por el enlace real al sistema de estado de trámite docente -->
                            <a href="#" data-repo-tramite="docente-estado" class="repo-btn repo-btn--navy">Estado de Trámite</a>
                        </div>
                    </article>
                    <article class="repo-card repo-tramite-card">
                        <div class="repo-tramite-card__head">
                            <span class="repo-tramite-card__icon repo-tramite-card__icon--green"><i class="material-icons" aria-hidden="true">school</i></span>
                            <div class="repo-tramite-card__meta">
                                <h3 class="repo-tramite-card__name">Estudiante</h3>
                                <p class="repo-tramite-card__desc">Egresados, bachilleres y titulados</p>
                            </div>
                        </div>
                        <div class="repo-tramite-card__actions">
                            <!-- TODO(cliente): reemplazar href="#" por el enlace real al formulario de inicio de trámite estudiante -->
                            <a href="#" data-repo-tramite="estudiante-inicio" class="repo-btn repo-btn--green">Inicio de Trámite</a>
                            <!-- TODO(cliente): reemplazar href="#" por el enlace real al sistema de estado de trámite (hasta 16 Marzo) -->
                            <a href="#" data-repo-tramite="estudiante-estado-1" class="repo-btn repo-btn--navy"><span class="repo-btn__main">Estado de Trámite</span><span class="repo-btn__meta">· hasta 16 Marzo</span></a>
                            <!-- TODO(cliente): reemplazar href="#" por el enlace real al sistema de estado de trámite (desde 17 Marzo) -->
                            <a href="#" data-repo-tramite="estudiante-estado-2" class="repo-btn repo-btn--navy"><span class="repo-btn__main">Estado de Trámite</span><span class="repo-btn__meta">· desde 17 Marzo</span></a>
                        </div>
                    </article>
                </div>
            </section>

            <!-- 3. Documentos para Redacción de Proyectos e Informes -->
            <section class="repo-section repo-section--soft" aria-labelledby="repo-formatos-title">
                <p class="repo-kicker">Biblioteca de Formatos</p>
                <h2 class="repo-title" id="repo-formatos-title">Documentos para Redacción de Proyectos e Informes</h2>
                <p class="repo-subtitle">Descarga los formatos y guías oficiales del Vicerrectorado de Investigación.</p>
                <div class="repo-card repo-formatos">
                    <div class="repo-tabs" role="tablist" aria-label="Categorías de formatos">
                        <button type="button" class="repo-tab is-active" role="tab" id="repo-tab-directivas" aria-selected="true" aria-controls="repo-panel-directivas">
                            <i class="material-icons" aria-hidden="true">fact_check</i>
                            <span>Directivas y errores comunes</span>
                        </button>
                        <button type="button" class="repo-tab" role="tab" id="repo-tab-proyectos" aria-selected="false" aria-controls="repo-panel-proyectos" tabindex="-1">
                            <i class="material-icons" aria-hidden="true">science</i>
                            <span>Formato de Proyectos</span>
                        </button>
                        <button type="button" class="repo-tab" role="tab" id="repo-tab-informes" aria-selected="false" aria-controls="repo-panel-informes" tabindex="-1">
                            <i class="material-icons" aria-hidden="true">bar_chart</i>
                            <span>Formato de Informes</span>
                        </button>
                        <button type="button" class="repo-tab" role="tab" id="repo-tab-guias" aria-selected="false" aria-controls="repo-panel-guias" tabindex="-1">
                            <i class="material-icons" aria-hidden="true">menu_book</i>
                            <span>Guías y Estilos de Redacción</span>
                        </button>
                        <button type="button" class="repo-tab" role="tab" id="repo-tab-posgrado" aria-selected="false" aria-controls="repo-panel-posgrado" tabindex="-1">
                            <i class="material-icons" aria-hidden="true">school</i>
                            <span>Formato de Posgrado</span>
                        </button>
                    </div>
                    <div class="repo-panels">
                        <div class="repo-panel" role="tabpanel" id="repo-panel-directivas" aria-labelledby="repo-tab-directivas" tabindex="0">
                            <ul class="repo-doc-list">
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Hoja de autorización de publicación, rellene los campos, imprima, firme y ponga su huella dactilar</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="hoja-autorizacion" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Errores Comunes en Investigación – Enfoque CUANTITATIVO</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="errores-cuantitativo" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Errores Comunes en Investigación – Enfoque CUALITATIVO</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="errores-cualitativo" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="repo-panel" role="tabpanel" id="repo-panel-proyectos" aria-labelledby="repo-tab-proyectos" tabindex="0" hidden>
                            <ul class="repo-doc-list">
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Proyecto de Investigación – Enfoque Cuantitativo</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="proyecto-cuantitativo" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Proyecto de Investigación – Enfoque Cualitativo</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="proyecto-cualitativo" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Anexo: Matriz de Consistencia del Proyecto de Investigación</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="matriz-consistencia" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="repo-panel" role="tabpanel" id="repo-panel-informes" aria-labelledby="repo-tab-informes" tabindex="0" hidden>
                            <ul class="repo-doc-list">
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Informe Final – Enfoque Cuantitativo</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="informe-cuantitativo" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Informe Final – Enfoque Cualitativo</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="informe-cualitativo" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Informe de Avance de Investigación</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="informe-avance" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="repo-panel" role="tabpanel" id="repo-panel-guias" aria-labelledby="repo-tab-guias" tabindex="0" hidden>
                            <ul class="repo-doc-list">
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Guía de Redacción Científica según Normas Vancouver</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="guia-vancouver" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Guía de Citación y Referencias Bibliográficas – APA 7.ª edición</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="guia-apa" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Manual de Redacción Académica y Uso de Conectores</span>
                                    <!-- TODO(cliente): reemplazar href="#" por el enlace real al documento -->
                                    <a href="#" data-repo-doc="manual-redaccion" class="repo-btn repo-btn--navy repo-btn--small"><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="repo-panel" role="tabpanel" id="repo-panel-posgrado" aria-labelledby="repo-tab-posgrado" tabindex="0" hidden>
                            <ul class="repo-doc-list">
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Proyecto de Tesis – Enfoque Cuantitativo (EPG)</span>
                                    <a href="/assets/repositorio/01_formato-de-proyecto--cuantitativo-epg-(2).docx" class="repo-btn repo-btn--navy repo-btn--small" download><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Proyecto de Tesis – Enfoque Cualitativo (EPG)</span>
                                    <a href="/assets/repositorio/02_formato-de-proyecto-cualitativo-epg-(2).docx" class="repo-btn repo-btn--navy repo-btn--small" download><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Informe Final de Tesis – Enfoque Cuantitativo (EPG)</span>
                                    <a href="/assets/repositorio/04_formato-informe-final--cuantitativo-epg-(1).docx" class="repo-btn repo-btn--navy repo-btn--small" download><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                                <li class="repo-doc-item">
                                    <span class="repo-doc-item__check"><i class="material-icons" aria-hidden="true">check</i></span>
                                    <span class="repo-doc-item__name">Formato de Informe Final de Tesis – Enfoque Cualitativo (EPG)</span>
                                    <a href="/assets/repositorio/03_formato-informe-final--cualitativo-epg-(1).docx" class="repo-btn repo-btn--navy repo-btn--small" download><i class="material-icons" aria-hidden="true">download</i><span>Descargar</span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4. Tramite Online de Constancia de Repositorio -->
            <section class="repo-section" aria-labelledby="repo-pasos-title">
                <p class="repo-kicker">Guía de Procedimientos</p>
                <h2 class="repo-title" id="repo-pasos-title">Tramite Online de Constancia de Repositorio</h2>
                <p class="repo-subtitle">Conoce los 5 pasos obligatorios para la tramitación virtual de tu constancia oficial expedida por el VRIN.</p>
                <div class="repo-stepper">
                    <ul class="repo-stepper__track">
                        <li class="repo-step-card">
                            <div class="repo-step-card__head">Paso 0</div>
                            <div class="repo-step-card__body">
                                <h3 class="repo-step-card__title">Requisitos</h3>
                                <ul class="repo-step-card__list">
                                    <li>Tesis digital en formato .pdf</li>
                                </ul>
                                <p class="repo-step-card__text"><strong>Documentos escaneados:</strong></p>
                                <ul class="repo-step-card__list">
                                    <li>Constancia de entrega de empastados</li>
                                    <li>Constancia de filtro de similitud o originalidad</li>
                                </ul>
                            </div>
                        </li>
                        <li class="repo-step-card">
                            <div class="repo-step-card__head">Paso 1</div>
                            <div class="repo-step-card__body">
                                <h3 class="repo-step-card__title">Ingresar y llenar</h3>
                                <p class="repo-step-card__text"><a class="repo-link" href="https://vrin.unamba.edu.pe/repositorio-institucional" target="_blank" rel="noopener noreferrer">https://vrin.unamba.edu.pe/repositorio-institucional</a></p>
                                <p class="repo-step-card__text">Una vez en la página, desplázate hacia la parte inferior hasta encontrar la Hoja de Autorización. Descárgala, complétala y escanéala.</p>
                            </div>
                        </li>
                        <li class="repo-step-card">
                            <div class="repo-step-card__head">Paso 2</div>
                            <div class="repo-step-card__body">
                                <h3 class="repo-step-card__title">Llenar el formulario</h3>
                                <p class="repo-step-card__text">En la página, haz clic en <strong>"INICIO DE TRÁMITE ONLINE"</strong>. A continuación, completa el formulario y asegúrate de adjuntar los documentos solicitados previamente.</p>
                            </div>
                        </li>
                        <li class="repo-step-card">
                            <div class="repo-step-card__head">Paso 3</div>
                            <div class="repo-step-card__body">
                                <h3 class="repo-step-card__title">Revisión y subsanación</h3>
                                <p class="repo-step-card__text">Revisa tu <strong>ESTADO DE TRÁMITE ONLINE</strong>. Si observas observaciones, corrige y aprueba los cambios solicitados dentro del plazo indicado.</p>
                            </div>
                        </li>
                        <li class="repo-step-card">
                            <div class="repo-step-card__head">Paso 4</div>
                            <div class="repo-step-card__body">
                                <h3 class="repo-step-card__title">Constancia aprobada</h3>
                                <p class="repo-step-card__text">Una vez aprobado el trámite, descarga tu constancia de repositorio. Recibirás la notificación final en tu correo institucional @unamba.edu.pe.</p>
                            </div>
                        </li>
                    </ul>
                    <div class="repo-stepper__controls">
                        <button type="button" class="repo-stepper__arrow" data-dir="-1" aria-label="Paso anterior"><i class="material-icons" aria-hidden="true">chevron_left</i></button>
                        <div class="repo-stepper__dots" role="group" aria-label="Seleccionar paso">
                            <button type="button" class="repo-stepper__dot is-active" data-step="0" aria-current="step" aria-label="Ir al paso 0">0</button>
                            <button type="button" class="repo-stepper__dot" data-step="1" aria-label="Ir al paso 1">1</button>
                            <button type="button" class="repo-stepper__dot" data-step="2" aria-label="Ir al paso 2">2</button>
                            <button type="button" class="repo-stepper__dot" data-step="3" aria-label="Ir al paso 3">3</button>
                            <button type="button" class="repo-stepper__dot" data-step="4" aria-label="Ir al paso 4">4</button>
                        </div>
                        <button type="button" class="repo-stepper__arrow" data-dir="1" aria-label="Paso siguiente"><i class="material-icons" aria-hidden="true">chevron_right</i></button>
                    </div>
                    <p class="repo-stepper__status" aria-live="polite" role="status">Paso 0 de 5: Requisitos</p>
                </div>
            </section>

            <!-- 5. Contáctanos -->
            <section class="repo-section repo-section--soft" aria-labelledby="repo-contacto-title">
                <p class="repo-kicker">Soporte &amp; Mesa de Ayuda</p>
                <h2 class="repo-title" id="repo-contacto-title">Contáctanos</h2>
                <p class="repo-subtitle">Estamos para asistirte durante tu proceso de registro y validación bibliográfica.</p>
                <div class="repo-contact-grid">
                    <article class="repo-card repo-contact-card">
                        <h3 class="repo-contact-card__title">
                            <span class="repo-contact-card__icon repo-contact-card__icon--blue"><i class="material-icons" aria-hidden="true">location_on</i></span>
                            Ubicación
                        </h3>
                        <p class="repo-contact-card__text">2do piso, Biblioteca Central – Campus UNAMBA, Abancay, Apurímac.</p>
                        <figure class="repo-contact-card__figure">
                            <img src="/assets/repositorio/ubi_repo_5.jpeg" alt="Pasillo del segundo piso de la Biblioteca Central, sede del Vicerrectorado de Investigación" loading="lazy">
                            <figcaption>Pabellón Central VRIN</figcaption>
                        </figure>
                    </article>
                    <article class="repo-card repo-contact-card">
                        <h3 class="repo-contact-card__title">
                            <span class="repo-contact-card__icon repo-contact-card__icon--green"><i class="fa fa-whatsapp" aria-hidden="true"></i></span>
                            WhatsApp y Correo
                        </h3>
                        <p class="repo-contact-card__text">Toda consulta es vía correo institucional o WhatsApp en horario establecido de oficina.</p>
                        <div class="repo-contact-box">
                            <p class="repo-contact-box__label">Buzón de consultas</p>
                            <a class="repo-contact-mail" href="mailto:repositorio@unamba.edu.pe"><i class="material-icons" aria-hidden="true">mail</i> repositorio@unamba.edu.pe</a>
                        </div>
                        <div class="repo-contact-box repo-contact-box--qr">
                            <img class="repo-contact-box__qr" src="/assets/repositorio/qrcode-generado.png" alt="Código QR del canal oficial de WhatsApp del VRIN" loading="lazy">
                            <div class="repo-contact-box__qr-text">
                                <p class="repo-contact-box__label">Canal Oficial VRIN</p>
                                <p>Escanea con tu celular o haz clic directo en el botón inferior para unirte.</p>
                            </div>
                        </div>
                        <!-- TODO(cliente): reemplazar href="#" por el enlace real de invitación al grupo de WhatsApp -->
                        <a href="#" data-repo-wa class="repo-btn repo-btn--green repo-btn--wa"><i class="fa fa-whatsapp" aria-hidden="true"></i><span>Unirme al grupo de WhatsApp</span></a>
                    </article>
                    <article class="repo-card repo-contact-card">
                        <h3 class="repo-contact-card__title">
                            <span class="repo-contact-card__icon repo-contact-card__icon--blue"><i class="material-icons" aria-hidden="true">schedule</i></span>
                            Horario de Atención <span class="repo-badge">Lunes – Viernes</span>
                        </h3>
                        <ul class="repo-schedule">
                            <li class="repo-schedule__row">
                                <span class="repo-schedule__turno"><span class="repo-dot repo-dot--blue"></span> Mañana</span>
                                <time class="repo-schedule__hora">07:30 – 01:00</time>
                            </li>
                            <li class="repo-schedule__row">
                                <span class="repo-schedule__turno"><span class="repo-dot repo-dot--green"></span> Tarde</span>
                                <time class="repo-schedule__hora">02:00 – 03:30</time>
                            </li>
                        </ul>
                        <p class="repo-note">* Todo trámite es estrictamente virtual y en las plataformas habilitadas.</p>
                    </article>
                </div>
            </section>

        </div>
      mode: htmlmixed
    type: template
    enabled: true
modal:
  code: null
  mode: htmlmixed
estado: false
---
