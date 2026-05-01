// ============================================
// script.js — JavaScript principal
// 1. Onglets connexion/inscription
// 2. Validation formulaires
// 3. AJAX check email
// 4. Filtrage produits
// 5. Diagnostic : progression + envoi AJAX + affichage résultat
// ============================================


// ============================================
// 1. ONGLETS : connexion / inscription
// ============================================
function afficherOnglet(onglet) {
    var formConn  = document.getElementById('form-connexion');
    var formInscr = document.getElementById('form-inscription');
    var tabConn   = document.getElementById('tab-conn');
    var tabInscr  = document.getElementById('tab-inscr');

    if (!formConn) return;

    if (onglet === 'connexion') {
        formConn.classList.remove('cache');
        formInscr.classList.add('cache');
        tabConn.classList.add('active');
        tabInscr.classList.remove('active');
    } else {
        formConn.classList.add('cache');
        formInscr.classList.remove('cache');
        tabInscr.classList.add('active');
        tabConn.classList.remove('active');
    }
}


// ============================================
// 2. VALIDATION — Formulaire connexion
// ============================================
var formConn = document.getElementById('form-conn');
if (formConn) {
    formConn.addEventListener('submit', function(e) {
        var valide = true;
        var email  = document.getElementById('email_conn');
        var mdp    = document.getElementById('mdp_conn');
        var errE   = document.getElementById('err-email-conn');
        var errM   = document.getElementById('err-mdp-conn');

        // Vérifier email
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            email.classList.add('champ-erreur');
            errE.classList.add('visible');
            valide = false;
        } else {
            email.classList.remove('champ-erreur');
            errE.classList.remove('visible');
        }

        // Vérifier mot de passe
        if (mdp.value.trim() === '') {
            mdp.classList.add('champ-erreur');
            errM.classList.add('visible');
            valide = false;
        } else {
            mdp.classList.remove('champ-erreur');
            errM.classList.remove('visible');
        }

        if (!valide) e.preventDefault();
    });
}


// ============================================
// 2b. VALIDATION — Formulaire inscription
// ============================================
var formInscr = document.getElementById('form-inscr');
if (formInscr) {
    formInscr.addEventListener('submit', function(e) {
        var valide = true;

        // Nom
        var nom    = document.getElementById('nom');
        var errNom = document.getElementById('err-nom');
        if (!nom || nom.value.trim() === '') {
            if (nom) nom.classList.add('champ-erreur');
            if (errNom) errNom.classList.add('visible');
            valide = false;
        } else {
            nom.classList.remove('champ-erreur');
            errNom.classList.remove('visible');
        }

        // Email
        var emailI  = document.getElementById('email_inscr');
        var errEI   = document.getElementById('err-email-inscr');
        if (emailI && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailI.value.trim())) {
            emailI.classList.add('champ-erreur');
            errEI.classList.add('visible');
            valide = false;
        } else if (emailI) {
            emailI.classList.remove('champ-erreur');
            errEI.classList.remove('visible');
        }

        // Mot de passe
        var mdpI  = document.getElementById('mdp_inscr');
        var errMI = document.getElementById('err-mdp-inscr');
        if (mdpI && mdpI.value.length < 6) {
            mdpI.classList.add('champ-erreur');
            errMI.classList.add('visible');
            valide = false;
        } else if (mdpI) {
            mdpI.classList.remove('champ-erreur');
            errMI.classList.remove('visible');
        }

        if (!valide) e.preventDefault();
    });
}


// ============================================
// 3. AJAX — Vérification email en temps réel
// ============================================
var emailInscr = document.getElementById('email_inscr');
if (emailInscr) {
    var timer = null;
    emailInscr.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(function() {
            var email = emailInscr.value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return;

            var data = new FormData();
            data.append('email', email);

            fetch('check_email.php', { method: 'POST', body: data })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    var errExiste = document.getElementById('err-email-existe');
                    if (res.existe) {
                        errExiste.textContent = 'Cet email est deja utilise.';
                        errExiste.classList.add('visible');
                        emailInscr.classList.add('champ-erreur');
                    } else {
                        errExiste.textContent = '';
                        errExiste.classList.remove('visible');
                        emailInscr.classList.remove('champ-erreur');
                    }
                })
                .catch(function() {});
        }, 500);
    });
}


// ============================================
// 4. FILTRAGE PRODUITS (page products.php)
// ============================================
var boutonsFiltre = document.querySelectorAll('.filter-btn');
if (boutonsFiltre.length > 0) {
    boutonsFiltre.forEach(function(btn) {
        btn.addEventListener('click', function() {
            boutonsFiltre.forEach(function(b) { b.classList.remove('actif'); });
            btn.classList.add('actif');

            var filtre  = btn.getAttribute('data-filtre');
            var cartes  = document.querySelectorAll('.product-card');
            var nbVisible = 0;

            cartes.forEach(function(carte) {
                if (filtre === 'tous' || carte.getAttribute('data-type') === filtre) {
                    carte.style.display = 'block';
                    nbVisible++;
                } else {
                    carte.style.display = 'none';
                }
            });

            var msgVide = document.getElementById('msg-vide');
            if (msgVide) msgVide.classList.toggle('cache', nbVisible > 0);
        });
    });
}


// ============================================
// 5. DIAGNOSTIC — Progression en temps réel
// ============================================
var formDiag = document.getElementById('form-diagnostic');
if (formDiag) {

    // Mettre à jour la barre de progression quand on coche une réponse
    var radios = formDiag.querySelectorAll('input[type="radio"]');

    radios.forEach(function(radio) {

        // Surligner la tuile sélectionnée
        radio.addEventListener('change', function() {
            // Retirer "choisie" de tous les labels du même groupe
            var nom = radio.getAttribute('name');
            var labels = formDiag.querySelectorAll('input[name="' + nom + '"]');
            labels.forEach(function(r) {
                r.parentElement.classList.remove('choisie');
            });
            // Ajouter "choisie" au label cliqué
            radio.parentElement.classList.add('choisie');

            // Recalculer la progression
            mettreAJourProgression();
        });
    });

    // Calculer combien de questions ont une réponse
    function mettreAJourProgression() {
        var total    = 6;
        var remplis  = 0;
        for (var i = 1; i <= total; i++) {
            if (formDiag.querySelector('input[name="q' + i + '"]:checked')) {
                remplis++;
            }
        }
        var pct = Math.round((remplis / total) * 100);
        var fill  = document.getElementById('progress-fill');
        var label = document.getElementById('pct-label');
        var qActu = document.getElementById('q-actuelle');
        if (fill) fill.style.width = pct + '%';
        if (label) label.textContent = pct + '%';
        if (qActu) qActu.textContent = remplis;
    }

    // ============================================
    // SOUMISSION DIAGNOSTIC via AJAX
    // ============================================
    formDiag.addEventListener('submit', function(e) {
        e.preventDefault();

        var errDiv = document.getElementById('err-diagnostic');

        // Vérifier toutes les questions
        var toutes = true;
        for (var i = 1; i <= 6; i++) {
            if (!formDiag.querySelector('input[name="q' + i + '"]:checked')) {
                toutes = false;
                break;
            }
        }

        if (!toutes) {
            errDiv.style.display = 'block';
            errDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        errDiv.style.display = 'none';

        // Afficher le spinner
        var charg = document.getElementById('chargement-diag');
        charg.classList.add('visible');
        formDiag.style.opacity = '0.5';
        formDiag.style.pointerEvents = 'none';
var data = new FormData();
        // Préparer les données
        for (var j = 1; j <= 6; j++) {

    let el = formDiag.querySelector('input[name="q' + j + '"]:checked');

    console.log("Q" + j + " =", el); // 👈 IMPORTANT

    if (!el) {
        alert("Question " + j + " non répondue !");
        return;
    }

    data.append('q' + j, el.value);
}

        // Envoyer au serveur AJAX
        fetch('http://localhost/projet/diagnostic_result.php', { method: 'POST', body: data })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                charg.classList.remove('visible');
                formDiag.style.opacity = '1';
                formDiag.style.pointerEvents = 'auto';

                if (res.erreur) {
                    alert('Erreur : ' + res.erreur);
                    return;
                }

                // Remplir le bloc résultat
                document.getElementById('res-titre').textContent       = res.label;
                document.getElementById('res-description').textContent = res.description;
                document.getElementById('res-conseils').textContent    = res.conseils;
                document.getElementById('res-lien').href = 'products.php';

                // Afficher les produits recommandés
                var grid = document.getElementById('reco-grid');
                grid.innerHTML = '';

                if (res.produits && res.produits.length > 0) {
                    res.produits.forEach(function(p) {
                        var card = document.createElement('div');
                        card.className = 'reco-card';
                        card.innerHTML =
    '<div class="reco-img">' +
        '<img src="images/' + p.image + '" alt="' + p.name + '">' +
    '</div>' +
    '<h4>' + p.name + '</h4>' +
    '<p class="reco-prix">' + parseFloat(p.prix).toFixed(2) + ' EUR</p>';
    grid.appendChild(card);
                    });
                } else {
                    grid.innerHTML = '<p style="font-family:Georgia,serif;color:var(--texte-gris);">Aucun produit disponible pour ce type.</p>';
                }

                // Afficher la zone résultat
                var zone = document.getElementById('resultat-zone');
                zone.classList.add('visible');

                // Défiler vers le résultat
                setTimeout(function() {
                    zone.scrollIntoView({ behavior: 'smooth' });
                }, 100);
            })
            .catch(function(err) {
                charg.classList.remove('visible');
                formDiag.style.opacity = '1';
                formDiag.style.pointerEvents = 'auto';
                alert('Erreur de connexion au serveur. Verifiez que XAMPP est lance.');
                console.error(err);
            });
    });
}


// ============================================
// 6. RECOMMENCER LE DIAGNOSTIC
// ============================================
function recommencer() {
    // Cacher le résultat
    var zone = document.getElementById('resultat-zone');
    if (zone) zone.classList.remove('visible');

    // Décocher tous les radios
    var formDiag = document.getElementById('form-diagnostic');
    if (formDiag) {
        var radios = formDiag.querySelectorAll('input[type="radio"]');
        radios.forEach(function(r) {
            r.checked = false;
            r.parentElement.classList.remove('choisie');
        });

        // Réinitialiser la barre de progression
        var fill  = document.getElementById('progress-fill');
        var label = document.getElementById('pct-label');
        var qActu = document.getElementById('q-actuelle');
        if (fill)  fill.style.width = '0%';
        if (label) label.textContent = '0%';
        if (qActu) qActu.textContent = '0';

        // Remonter vers le formulaire
        formDiag.scrollIntoView({ behavior: 'smooth' });
    }
}
function ouvrirModal() {
    document.getElementById("checkoutModal").style.display = "flex";
}

function fermerModal() {
    document.getElementById("checkoutModal").style.display = "none";
}
