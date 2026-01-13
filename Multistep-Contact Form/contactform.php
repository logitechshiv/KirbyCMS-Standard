 <!-- Interactive Conversion Flow (The Quiz Idea) -->
    <?php

$level = $block->section_title_level()->or('h2')->value();
?>

        <div class="min-h-[calc(100vh-80px)] flex items-center bg-white relative z-10 overflow-hidden">
           <?php if (!$page->isHomePage()): ?>
            <div class="absolute top-10 right-0 w-2/3 h-full bg-brand-light/30 -z-10 organic-shape-2 translate-x-1/4">
            </div>
            <?php endif; ?>
        <section id="quiz" class="w-full py-8 xl:py-12 relative scroll-mt-20">
            <div class="w-full max-w-4xl mx-auto  px-4 sm:px-6 lg:px-8">
               <div class="relative z-10 mb-5 sm:mb-12 text-center">
                 <?php if ($block->section_title()->isNotEmpty()): ?>
                     <<?= $level ?> class="font-serif <?= $block->section_title_class()->value() ?> text-brand-dark mb-4">
                       <?= $block->section_title()->value() ?>                      <?php if ($block->heading_tagline()->isNotEmpty()): ?>
                    <span class="italic text-brand-accent relative inline-block">
                        <?= $block->heading_tagline()->html() ?>
                        <svg class="absolute w-full h-3 -bottom-1 left-0 text-brand-accent/20" viewBox="0 0 100 10"
                                preserveAspectRatio="none">
                                <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="2" fill="none"></path>
                            </svg>
                    </span>
                     <?php endif ?>
                      </<?= $level ?>>
                     <?php endif ?>

                    
                     <?php if ($block->section_subtitle()->isNotEmpty()): ?>
                    <div class="text-brand-dark/70 space-y-4"><?= $block->section_subtitle()->kt() ?></div>
                        <?php endif ?>
                </div>  
                <div
                    class="bg-brand-light/30 rounded sm:rounded-3xl p-4 sm:p-8 lg:p-16 border border-brand-dark/5 shadow-2xl relative overflow-hidden">
                    <!-- Decorative BG -->
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-brand-accent/10 rounded-full blur-3xl -mr-32 -mt-32">
                    </div>

                    <!-- Progress Bar -->


                    <div class="max-w-xl mx-auto mb-5 sm:mb-8">
                            <div class="w-full bg-brand-dark/10 rounded-full h-2 overflow-hidden">
                                <div id="quiz-progress-bar"
                                    class="bg-brand-accent h-full rounded-full transition-all duration-500"></div>
                            </div>
                        </div>

                    <!-- Simple JS Quiz Mockup -->
                    <div id="quiz-container" class="max-w-xl mx-auto">

                <?php
                $steps = site()->quiz_steps()->toStructure();
                $step = 1;
                ?>

                <!-- QUIZ STEPS -->
                <?php foreach ($steps as $quiz_step): ?>
                    <div
                        class="quiz-step <?= $step > 1 ? 'hidden opacity-0' : '' ?> transition-opacity duration-500"
                        data-step="<?= $step ?>"   data-question="true"
                    >
                        <p class="text-xl font-serif text-brand-dark mb-6">
                            <?= $quiz_step->question()->html() ?>
                        </p>

                        <div class="space-y-3">
                            <?php $i = 0; foreach ($quiz_step->options()->toStructure() as $option): ?>
                                <button
                                    type="button"
                                    class="flex quiz-option w-full text-left p-4 bg-white border border-brand-dark/10 rounded-xl hover:border-brand-accent hover:shadow-md transition-all text-brand-dark/80 group" onclick="selectQuizOption(this, <?= $step ?>)"
                                >
                                    <span
                                        class="shrink-0 w-6 h-6 rounded-full border border-brand-dark/20 inline-flex items-center justify-center mr-3
                                        group-hover:bg-brand-accent group-hover:border-brand-accent group-hover:text-white transition-colors">
                                        <?= chr(65 + $i) ?>
                                    </span>

                                    <?= $option->option_text()->html() ?>
                                </button>
                            <?php $i++; endforeach ?>
                        </div>
                    </div>
                <?php $step++; endforeach ?>


                <!-- LEAD STEP 1 -->
                <div class="quiz-step hidden opacity-0 transition-opacity duration-500" data-step="<?= $step ?>">
                    <h3 class="text-xl font-serif text-brand-dark mb-4">
                        Lass uns unverbindlich sprechen.
                    </h3>

                    <form class="quiz-form space-y-4" onsubmit="event.preventDefault(); nextStep(<?= $step+1 ?>)">
                        <div class="form-group">
                            <label class="block text-xs uppercase tracking-wider text-brand-dark/50 mb-1">
                                Vorname
                            </label>
                            <input id="name" type="text" autocomplete="name" required class="w-full bg-white border border-brand-dark/10 p-3 rounded-lg focus:outline-none focus:border-brand-primary" placeholder="Dein Name">
                            <div id="name-error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <div class="form-group">
                            <label class="block text-xs uppercase tracking-wider text-brand-dark/50 mb-1">
                                E-Mail Adresse
                            </label>
                           <input id="email" type="email" autocomplete="email" required class="w-full bg-white border border-brand-dark/10 p-3 rounded-lg focus:outline-none focus:border-brand-primary" placeholder="deine@email.de" enterkeyhint="next">
                            <div id="email-error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <button type="submit" class="w-full bg-brand-dark text-white py-3 rounded-lg">
                            Nächste
                        </button>
                    </form>
                </div>

                <?php $step++; ?>

                <!-- LEAD STEP 2 -->
                 <div class="quiz-step hidden opacity-0 transition-opacity duration-500" data-step="<?= $step  ?>">
                            <h3 class="text-xl font-serif text-brand-dark mb-4">Lass uns unverbindlich
                                sprechen.</h3>
                            <p class="text-sm mb-8 text-brand-dark/60">Sichere dir dein kostenloses
                                15-minütiges Orientierungsgespräch.</p>

                             <form class="space-y-4" onsubmit="submitQuiz(event)">
                                 <div class="form-group">
                                     <label for="telefon"
                                         class="block text-xs uppercase tracking-wider text-brand-dark/50 mb-1">Telefon*</label>
                                     <input required id="telefon" type="tel" name="telefon" autocomplete="name"
                                         class="w-full bg-white border border-brand-dark/10 p-3 rounded-lg focus:outline-none focus:border-brand-primary"
                                         placeholder="Telefon">
                                     <div id="telefon-error" class="text-red-500 text-sm mt-1 hidden"></div>
                                 </div>
                                 <div>
                                     <label for="policy" class="flex items-start gap-2">
                                         <input type="checkbox" required name="policy" id="policy" class="mt-1.5">
                                     <div id="policy-error" class="text-red-500 text-sm mt-1 hidden"></div>
                                         <span>
                                             Informationen zum Datenschutz bzgl. Ihrer Anfrage finden Sie hier:
                                           <a href="/datenschutz" style="text-decoration-line: underline;">Datenschutzerklärung</a>
                                         </span>
                                     </label>
                                 </div>
                                 <input type="hidden" name="submit" value="1">
                                 <button type="submit"
                                     class="w-full bg-brand-dark text-white py-4 rounded-lg hover:bg-brand-primary transition-colors shadow-lg mt-4 font-medium flex items-center justify-center gap-2">
                                     Kostenloses Gespräch anfragen
                                     <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                 </button>
                                
                                 
                             </form>
                         </div>
                     </div>

                </div>
             </div>
         </section>
          </div>