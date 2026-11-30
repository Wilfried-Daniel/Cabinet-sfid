<section aria-label="contact section" class="w-full bg-blue-950/90 pt-25 pb-10 px-6 md:pb-22 md:pt-40 md:px-12 lg:px-24">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10">

        <!-- Colonne gauche -->
        <div data-aos="fade-right" data-aos-duration="1500">
            <p class="font-bebas text-sm tracking-widest text-blue-600 uppercase block mb-6 md:text-md lg:text-lg">CONTACT</p>
            <h1 class="font-cardo font-semibold text-3xl md:text-4xl xl:text-5xl text-white leading-none mb-6">
                Parlons de votre dossier.
            </h1>
            <p class="font-inter text-slate-400 text-[15px] leading-relaxed mb-8 max-w-md">
                Décrivez-nous votre projet ou votre besoin, nous revenons vers vous sous 24 à 48h ouvrées.
            </p>

            <ul class="font-inter tracking-wider space-y-3 text-sm text-slate-300 mb-8">
                <li class="flex items-center gap-3">
                    <span class="text-blue-400">
                        <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span> Angré 8eme Tranche, Cocody, Abidjan
                </li>
                <li class="flex items-center gap-3">
                    <span class="text-blue-400">
                        <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </span> secretariatsfid@gmail.com
                </li>
                <li class="flex items-center gap-3">
                    <span class="text-blue-400">
                        <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </span> (+225) 05 66 935 322 / 07 57 427 292
                </li>
                <li class="flex items-center gap-3">
                    <span class="text-blue-400">
                        <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 2048 2048">
                            <path d="M0 0h2048v2048H0z" fill="none" />
                            <path fill="currentColor" d="M2048 384v1280H0V384h640V256q0-27 10-50t27-40t41-28t50-10h512q27 0 50 10t40 27t28 41t10 50v128zm-1280 0h512V256H768zM128 512v185l640 319V896h512v120l640-319V512zm768 512v128h256v-128zm1024 512V839l-640 321v120H768v-120L128 839v697z" />
                        </svg>

                    </span> Lundi — Vendredi, 8h—17h
                </li>
            </ul>

            <!-- Carte Google Maps : Cabinet SFID -->
            <div class="rounded-2xl overflow-hidden border border-slate-700/50 h-72">
                <iframe
                    class="w-full h-full"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.142363700227!2d-3.9733458242896016!3d5.395267735243579!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfc1ebe0dbd4ab5b%3A0xbd810e07b2d7283!2sSFID%20(Soci%C3%A9t%C3%A9%20Financi%C3%A8re%20de%20l'Innovation%20et%20du%20D%C3%A9veloppement)!5e0!3m2!1sfr!2sci!4v1786378007884!5m2!1sfr!2sci"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            <a
                href="https://maps.google.com/?cid=853450685712003715"
                target="_blank"
                rel="noopener noreferrer"
                class="sans text-xs text-blue-400 hover:text-blue-300 mt-2 inline-block">
                Voir en plein écran →
            </a>
        </div>

        <!-- Colonne droite : formulaire -->
        <div class="bg-white/10 border border-slate-700/40 rounded-2xl p-8" data-aos="fade-left" data-aos-duration="1500">
            <!-- Zone d'affichage des messages de succès ou d'erreur -->
            <?php if (isset($_SESSION['form_feedback'])): ?>
                <div class="flex items-start gap-3 p-4 mb-6 text-sm rounded-xl border shadow-lg shadow-black/10 <?php echo $_SESSION[
                    'form_feedback'
                ]['success']
                    ? 'text-emerald-100 bg-emerald-500/10 border-emerald-400/30'
                    : 'text-rose-100 bg-rose-500/10 border-rose-400/30'; ?>" role="alert">
                    <span class="mt-0.5 text-base leading-none <?php echo $_SESSION['form_feedback']['success'] ? 'text-emerald-300' : 'text-rose-300'; ?>" aria-hidden="true">
                        <?php echo $_SESSION['form_feedback']['success'] ? '✓' : '!'; ?>
                    </span>
                    <p class="leading-relaxed"><?php echo htmlspecialchars($_SESSION['form_feedback']['message'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <?php unset($_SESSION['form_feedback']);
                // On nettoie le message pour ne pas l'afficher à nouveau
                ?>
            <?php endif; ?>

            <form id="contact-form" action="index.php?action=send" method="POST" class="font-jakarta space-y-6">

                <!-- NOM ET TEL -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-bold text-xs tracking-widest text-white mb-2">NOM COMPLET *</label>
                        <input type="text" id="fullname" name="fullname" placeholder="Kouadio N'Guessan"
                            class="w-full bg-blue-300/10 border border-slate-700 rounded-lg px-4 py-2.5 text-sm text-slate-200 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/50" required>
                        <p id="msg-fullname" class="text-xs mt-1.5 hidden"></p>
                    </div>
                    <div>
                        <label class="block text-xs tracking-widest font-bold text-white mb-2">TÉLÉPHONE *</label>
                        <input type="tel" id="phone" name="phone" placeholder="+225 07 00 00 00 00"
                            class="w-full bg-blue-300/10 border border-slate-700 rounded-lg px-4 py-2.5 text-sm text-slate-200 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/50" required>
                        <p id="msg-phone" class="text-xs mt-1.5 hidden"></p>
                    </div>
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="block text-xs tracking-widest font-bold text-white mb-2">EMAIL *</label>
                    <input type="email" id="email" name="email" placeholder="vous@entreprise.ci"
                        class="w-full bg-blue-300/10 border border-slate-700 rounded-lg px-4 py-2.5 text-sm text-slate-200 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/50" required>
                    <p id="msg-email" class="text-xs mt-1.5 hidden"></p>
                </div>

                <!-- SERVICE CONCERNE -->
                <div>
                    <label class="block text-xs tracking-widest font-bold text-white mb-2">SERVICE CONCERNÉ *</label>
                    <select id="service" name="service" class="w-full bg-blue-300/10 border border-slate-700 rounded-lg px-4 py-2.5 text-sm text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50" required>
                        <option value="" disabled selected class="bg-slate-500 text-slate-300">-- Sélectionnez un service --</option>
                        <option class="bg-slate-500 text-slate-300">Création d'entreprise</option>
                        <option class="bg-slate-500 text-slate-300">Conseil juridique / social</option>
                        <option class="bg-slate-500 text-slate-300">Conseil fiscal</option>
                        <option class="bg-slate-500 text-slate-300">Audit et comptabilité</option>
                        <option class="bg-slate-500 text-slate-300">Recherche de financement</option>
                        <option class="bg-slate-500 text-slate-300">Agrément à l'investissement</option>
                        <option class="bg-slate-500 text-slate-300">Autre demande</option>
                    </select>
                    <p id="msg-service" class="text-xs mt-1.5 hidden"></p>
                </div>

                <!-- MESSAGE -->
                <div>
                    <label class="block text-xs tracking-widest font-bold text-white mb-2">VOTRE MESSAGE *</label>
                    <textarea id="message" name="message" rows="9" placeholder="Décrivez votre projet ou votre besoin..."
                        class="w-full bg-blue-300/10 border border-slate-700 rounded-lg px-4 py-2.5 text-sm text-slate-200 placeholder:text-slate-400 resize-y focus:outline-none focus:ring-2 focus:ring-blue-500/50" required></textarea>
                    <p id="msg-message" class="text-xs mt-1.5 hidden"></p>
                </div>

                <!-- ENVOYER -->
                <button type="submit" id="submit-btn" disabled
                    class="bg-slate-800 text-slate-400 opacity-60 cursor-not-allowed text-sm font-semibold px-6 py-3 rounded-xl transition-all duration-300">
                    Envoyer la demande
                </button>
                <!-- <button type="submit"
                    class="bg-blue-600 hover:bg-blue-900 transition-colors text-white text-sm font-semibold px-6 py-3 rounded-xl cursor-pointer">
                    Envoyer la demande
                </button> -->

            </form>
        </div>
    </div>
</section>
