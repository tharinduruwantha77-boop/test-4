<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
sff_require_admin_page();

$data = sff_load_site_data();
$jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
$serverDataJson = json_encode($data, $jsonFlags) ?: '{}';
$csrf = sff_csrf_token();
$adminUser = (string)($_SESSION['sff_admin_user'] ?? 'admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Safe Future Foundation</title>
    <link rel="icon" type="image/png" href="assets/logonew.png">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Noto+Sans+Sinhala:wght@400;600;700&family=Noto+Sans+Tamil:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: #eef4ef; }
        .adm-wrap { display: grid; grid-template-columns: 260px minmax(0, 1fr); min-height: 100vh; }
        .adm-sidebar {
            background: var(--forest-950); color: #fff; padding: 1.5rem 1.15rem;
            display: flex; flex-direction: column; gap: 0.45rem; position: sticky; top: 0; height: 100vh;
        }
        .adm-brand { display: flex; align-items: center; gap: 0.7rem; padding: 0.3rem 0.4rem 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.12); margin-bottom: 0.6rem; }
        .adm-brand img { width: 42px; height: 42px; background: #fff; border-radius: 12px; padding: 3px; object-fit: contain; }
        .adm-nav-btn {
            text-align: left; padding: 0.72rem 0.95rem; border-radius: 12px; font-size: 0.88rem; font-weight: 600;
            color: rgba(255,255,255,0.82); transition: all 0.2s; display: flex; align-items: center; gap: 0.6rem;
        }
        .adm-nav-btn:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .adm-nav-btn.active { background: var(--gold-500); color: var(--forest-950); font-weight: 800; }
        .adm-spacer { flex: 1; }
        .adm-main { padding: 2rem 2.4rem 4rem; max-width: 1180px; }
        .adm-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.8rem; }
        .adm-top h1 { font-family: 'Fraunces', serif; font-size: 1.9rem; color: var(--forest-900); }
        .adm-panel { display: none; }
        .adm-panel.active { display: block; animation: fadeIn 0.25s ease; }
        .adm-card { background: #fff; border: 1px solid var(--border); border-radius: 20px; padding: 1.7rem; box-shadow: var(--shadow-xs); margin-bottom: 1.4rem; }
        .adm-card h2 { font-family: 'Fraunces', serif; font-size: 1.25rem; color: var(--forest-900); margin-bottom: 1rem; }
        .adm-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.4rem; }
        .adm-stat { background: #fff; border: 1px solid var(--border); border-radius: 18px; padding: 1.3rem 1.4rem; box-shadow: var(--shadow-xs); }
        .adm-stat .num { font-family: 'Fraunces', serif; font-size: 2rem; color: var(--forest-700); line-height: 1.1; }
        .adm-stat .lbl { font-size: 0.82rem; color: var(--ink-soft); margin-top: 0.25rem; }
        .adm-media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; }
        .adm-item { background: var(--bg); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; }
        .adm-item-thumb { height: 150px; background: #102418; position: relative; }
        .adm-item-thumb img, .adm-item-thumb video { width: 100%; height: 100%; object-fit: cover; }
        .adm-item-body { padding: 0.8rem; display: flex; flex-direction: column; gap: 0.45rem; flex: 1; }
        .adm-item-actions { display: flex; gap: 0.4rem; margin-top: auto; }
        .adm-list-row { display: grid; grid-template-columns: 76px 1fr auto; gap: 1rem; align-items: center; padding: 0.9rem; border: 1px solid var(--border); border-radius: 14px; background: var(--bg); margin-bottom: 0.75rem; }
        .adm-list-row img { width: 76px; height: 76px; object-fit: cover; border-radius: 10px; }
        .tri-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.75rem; }
        @media (max-width: 900px) {
            .adm-wrap { grid-template-columns: 1fr; }
            .adm-sidebar { position: relative; height: auto; flex-direction: row; flex-wrap: wrap; }
            .adm-brand, .adm-spacer { display: none; }
            .adm-main { padding: 1.2rem; }
            .tri-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="adm-wrap">
        <aside class="adm-sidebar">
            <div class="adm-brand">
                <img src="assets/logonew.png" alt="Logo">
                <div>
                    <strong style="display:block;font-size:0.9rem;">Safe Future</strong>
                    <span style="font-size:0.72rem;color:var(--gold-400);">Admin • <?= htmlspecialchars($adminUser, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>
            <button type="button" class="adm-nav-btn active" data-tab="overview">Overview</button>
            <button type="button" class="adm-nav-btn" data-tab="hero">Hero, Contact &amp; Bank</button>
            <button type="button" class="adm-nav-btn" data-tab="media">Photos &amp; Videos</button>
            <button type="button" class="adm-nav-btn" data-tab="team">Team &amp; Galleries</button>
            <button type="button" class="adm-nav-btn" data-tab="certs">Certifications</button>
            <button type="button" class="adm-nav-btn" data-tab="cases">Beneficiaries</button>
            <button type="button" class="adm-nav-btn" data-tab="security">Security &amp; Backup</button>
            <div class="adm-spacer"></div>
            <a href="index.php" class="adm-nav-btn" target="_blank">↗ View Live Site</a>
            <a href="donation.php" class="adm-nav-btn" target="_blank">↗ View Donate Page</a>
            <a href="api.php?action=logout" class="adm-nav-btn" style="color:#fca5a5;">Log Out</a>
        </aside>

        <main class="adm-main">
            <div class="adm-top">
                <div>
                    <h1>Website Content Manager</h1>
                    <p style="font-size:0.88rem;color:var(--ink-soft);">Edit English, Sinhala (සිංහල), Tamil (தமிழ்), photos, videos &amp; donation cases.</p>
                </div>
                <button type="button" class="btn btn-emerald" id="saveAllBtn">Save All Changes</button>
            </div>

            <!-- OVERVIEW -->
            <section class="adm-panel active" id="tab-overview">
                <div class="adm-stats" id="admStats"></div>
                <div class="adm-card">
                    <h2>Quick Guide</h2>
                    <p style="color:var(--ink-muted);margin-bottom:0.8rem;">
                        You can edit everything right here in this dashboard — OR visit <a href="index.php" style="color:var(--emerald-600);font-weight:700;">index.php</a> while logged in and click the floating <strong>Edit Site</strong> button to edit text, photos, and videos directly on the live page!
                    </p>
                    <p style="color:var(--ink-muted);font-size:0.9rem;">
                        Uploaded photos and videos are stored safely inside the <code>uploads/</code> folder. All text &amp; Sinhala/Tamil translations are saved to <code>data/site-data.json</code> with automatic backups.
                    </p>
                </div>
            </section>

            <!-- HERO, CONTACT & BANK -->
            <section class="adm-panel" id="tab-hero">
                <div class="adm-card">
                    <h2>Branding &amp; Hero Images</h2>
                    <div class="tri-grid">
                        <div class="form-field">
                            <label>Hero Background Photo</label>
                            <input type="file" class="form-input" accept="image/*" data-upload-target="meta.heroImage">
                            <input type="text" class="form-input" style="margin-top:6px;" id="inpHeroImg">
                        </div>
                        <div class="form-field">
                            <label>Site Logo</label>
                            <input type="file" class="form-input" accept="image/*" data-upload-target="meta.logo">
                            <input type="text" class="form-input" style="margin-top:6px;" id="inpLogo">
                        </div>
                        <div class="form-field">
                            <label>SL Waldren Partner Logo</label>
                            <input type="file" class="form-input" accept="image/*" data-upload-target="meta.partnerLogo">
                            <input type="text" class="form-input" style="margin-top:6px;" id="inpPartnerLogo">
                        </div>
                    </div>
                </div>

                <div class="adm-card">
                    <h2>Hero Text (English / සිංහල / தமிழ்)</h2>
                    <div id="heroFields"></div>
                </div>

                <div class="adm-card">
                    <h2>Contact &amp; Bank Details</h2>
                    <div class="tri-grid">
                        <div class="form-field"><label>Phone</label><input class="form-input" id="inpPhone"></div>
                        <div class="form-field"><label>Email</label><input class="form-input" id="inpEmail"></div>
                        <div class="form-field"><label>WhatsApp (94...)</label><input class="form-input" id="inpWa"></div>
                    </div>
                    <div class="tri-grid" style="margin-top:0.8rem;">
                        <div class="form-field"><label>Address (EN)</label><input class="form-input" id="inpAddrEn"></div>
                        <div class="form-field"><label>Address (SI)</label><input class="form-input" id="inpAddrSi"></div>
                        <div class="form-field"><label>Address (TA)</label><input class="form-input" id="inpAddrTa"></div>
                    </div>
                    <hr style="border:none;border-top:1px solid var(--border);margin:1.1rem 0;">
                    <div class="form-row">
                        <div class="form-field"><label>Bank Account Name</label><input class="form-input" id="inpBankAccName"></div>
                        <div class="form-field"><label>Bank Account Number</label><input class="form-input" id="inpBankAccNo"></div>
                    </div>
                    <div class="tri-grid" style="margin-top:0.8rem;">
                        <div class="form-field"><label>Bank Branch (EN)</label><input class="form-input" id="inpBankEn"></div>
                        <div class="form-field"><label>Bank Branch (SI)</label><input class="form-input" id="inpBankSi"></div>
                        <div class="form-field"><label>Bank Branch (TA)</label><input class="form-input" id="inpBankTa"></div>
                    </div>
                </div>
            </section>

            <!-- MEDIA (PHOTOS & VIDEOS) -->
            <section class="adm-panel" id="tab-media">
                <div class="adm-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.8rem;margin-bottom:1rem;">
                        <h2 style="margin:0;">What We Do — Photos &amp; Videos</h2>
                        <button type="button" class="btn btn-emerald btn-sm" id="admAddMediaBtn">+ Upload Photo / Video</button>
                    </div>
                    <div class="adm-media-grid" id="admMediaGrid"></div>
                </div>
            </section>

            <!-- TEAM -->
            <section class="adm-panel" id="tab-team">
                <div id="admTeamList"></div>
            </section>

            <!-- CERTS -->
            <section class="adm-panel" id="tab-certs">
                <div class="adm-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.8rem;margin-bottom:1rem;">
                        <h2 style="margin:0;">Approvals &amp; Certifications</h2>
                        <button type="button" class="btn btn-emerald btn-sm" id="admAddCertBtn">+ Add Certificate</button>
                    </div>
                    <div class="adm-media-grid" id="admCertsGrid"></div>
                </div>
            </section>

            <!-- BENEFICIARIES -->
            <section class="adm-panel" id="tab-cases">
                <div class="adm-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.8rem;margin-bottom:1rem;">
                        <h2 style="margin:0;">Beneficiaries / Donation Cases</h2>
                        <button type="button" class="btn btn-emerald btn-sm" id="admAddCaseBtn">+ Add Beneficiary</button>
                    </div>
                    <div id="admCasesList"></div>
                </div>
            </section>

            <!-- SECURITY -->
            <section class="adm-panel" id="tab-security">
                <div class="adm-card">
                    <h2>Change Admin Password</h2>
                    <div class="form-row">
                        <div class="form-field"><label>Username</label><input class="form-input" id="secUser" value="<?= htmlspecialchars($adminUser, ENT_QUOTES, 'UTF-8') ?>"></div>
                        <div class="form-field"><label>New Password (min 6 characters)</label><input class="form-input" id="secPass" type="password"></div>
                    </div>
                    <button type="button" class="btn btn-emerald btn-sm" style="margin-top:0.9rem;" id="secSaveBtn">Update Login Credentials</button>
                </div>
                <div class="adm-card">
                    <h2>Backup &amp; Restore</h2>
                    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;">
                        <button type="button" class="btn btn-outline btn-sm" id="admExportBtn">Download site-data.json Backup</button>
                        <button type="button" class="btn btn-sm" style="background:var(--danger);color:#fff;" id="admResetBtn">Restore Factory Default Data</button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div class="modal-backdrop" id="admModal">
        <div class="dialog-box">
            <div class="editor-dialog-header">
                <h3 id="admModalTitle">Edit</h3>
                <button type="button" class="modal-close" id="admModalClose">✕</button>
            </div>
            <div class="editor-dialog-body" id="admModalBody"></div>
        </div>
    </div>
    <div class="toast" id="toast"></div>

    <script>
        const CSRF = <?= json_encode($csrf, $jsonFlags) ?>;
        let DATA = <?= $serverDataJson ?>;
        const $ = (s, r = document) => r.querySelector(s);
        const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const toast = m => { const t = $('#toast'); t.textContent = m; t.classList.add('show'); clearTimeout(toast._t); toast._t = setTimeout(() => t.classList.remove('show'), 2800); };

        async function uploadFile(file) {
            const fd = new FormData(); fd.append('file', file);
            const r = await fetch('api.php?action=upload', { method: 'POST', headers: { 'X-CSRF-Token': CSRF }, body: fd });
            const j = await r.json();
            if (!r.ok || !j.ok) throw new Error(j.error || 'Upload failed');
            return j;
        }

        async function saveAll() {
            const r = await fetch('api.php?action=save', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF },
                body: JSON.stringify(DATA)
            });
            const j = await r.json();
            if (r.ok && j.ok) toast('All changes saved to server!');
            else toast(j.error || 'Save failed');
        }

        function openModal(title, html, bind) {
            $('#admModalTitle').textContent = title;
            $('#admModalBody').innerHTML = html;
            $('#admModal').classList.add('open');
            if (bind) bind($('#admModalBody'));
        }
        const closeModal = () => $('#admModal').classList.remove('open');
        $('#admModalClose').onclick = closeModal;
        $('#admModal').onclick = e => { if (e.target.id === 'admModal') closeModal(); };

        // Tabs
        $$('.adm-nav-btn[data-tab]').forEach(btn => {
            btn.onclick = () => {
                $$('.adm-nav-btn').forEach(b => b.classList.remove('active'));
                $$('.adm-panel').forEach(p => p.classList.remove('active'));
                btn.classList.add('active');
                $('#tab-' + btn.dataset.tab).classList.add('active');
            };
        });

        function renderAdmin() {
            const vids = DATA.media.filter(m => m.type === 'video').length;
            const imgs = DATA.media.length - vids;
            $('#admStats').innerHTML = `
                <div class="adm-stat"><div class="num">${imgs}</div><div class="lbl">Gallery Photos</div></div>
                <div class="adm-stat"><div class="num">${vids}</div><div class="lbl">Gallery Videos</div></div>
                <div class="adm-stat"><div class="num">${DATA.certifications.length}</div><div class="lbl">Certifications</div></div>
                <div class="adm-stat"><div class="num">${DATA.beneficiaries.length}</div><div class="lbl">Beneficiary Cases</div></div>
            `;

            // Hero & Contact
            $('#inpHeroImg').value = DATA.meta.heroImage || '';
            $('#inpLogo').value = DATA.meta.logo || '';
            $('#inpPartnerLogo').value = DATA.meta.partnerLogo || '';
            $('#inpPhone').value = DATA.contact.phone || '';
            $('#inpEmail').value = DATA.contact.email || '';
            $('#inpWa').value = DATA.meta.whatsappNumber || '';
            $('#inpAddrEn').value = DATA.contact.address.en || '';
            $('#inpAddrSi').value = DATA.contact.address.si || '';
            $('#inpAddrTa').value = DATA.contact.address.ta || '';
            $('#inpBankAccName').value = DATA.bank.accountName || '';
            $('#inpBankAccNo').value = DATA.bank.accountNumber || '';
            $('#inpBankEn').value = DATA.bank.bankName.en || '';
            $('#inpBankSi').value = DATA.bank.bankName.si || '';
            $('#inpBankTa').value = DATA.bank.bankName.ta || '';

            $('#heroFields').innerHTML = ['label', 'heading', 'subheading', 'description'].map(k => `
                <div style="margin-bottom:0.9rem;">
                    <div style="font-size:0.78rem;font-weight:800;color:var(--forest-700);text-transform:uppercase;margin-bottom:0.35rem;">${k}</div>
                    <div class="tri-grid">
                        <textarea class="form-textarea" style="min-height:66px;" data-hero="${k}.en" placeholder="English">${esc(DATA.hero[k].en || '')}</textarea>
                        <textarea class="form-textarea" style="min-height:66px;" data-hero="${k}.si" placeholder="සිංහල">${esc(DATA.hero[k].si || '')}</textarea>
                        <textarea class="form-textarea" style="min-height:66px;" data-hero="${k}.ta" placeholder="தமிழ்">${esc(DATA.hero[k].ta || '')}</textarea>
                    </div>
                </div>
            `).join('');
            $$('[data-hero]').forEach(el => {
                el.oninput = () => { const [k, l] = el.dataset.hero.split('.'); DATA.hero[k][l] = el.value; };
            });

            // Media grid
            $('#admMediaGrid').innerHTML = DATA.media.map((m, i) => `
                <div class="adm-item">
                    <div class="adm-item-thumb">
                        ${m.type === 'video' ? `<video src="${esc(m.src)}" muted preload="metadata"></video><span class="video-badge">VIDEO</span>` : `<img src="${esc(m.src)}" alt="">`}
                    </div>
                    <div class="adm-item-body">
                        <div style="font-size:0.82rem;font-weight:700;">${esc(m.caption.en || m.src)}</div>
                        <div class="adm-item-actions">
                            <button type="button" class="btn btn-outline btn-sm" data-m-edit="${i}">Edit</button>
                            <button type="button" class="btn btn-sm" style="background:var(--danger-soft);color:var(--danger);" data-m-del="${i}">Delete</button>
                        </div>
                    </div>
                </div>
            `).join('');

            // Team
            $('#admTeamList').innerHTML = DATA.team.map((tm, mIdx) => `
                <div class="adm-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.8rem;margin-bottom:1rem;">
                        <h2 style="margin:0;">${esc(tm.name.en)} — ${esc(tm.title.en)}</h2>
                        <button type="button" class="btn btn-emerald btn-sm" data-tm-add="${mIdx}">+ Add Gallery Photo</button>
                    </div>
                    <div class="adm-media-grid">
                        ${tm.gallery.map((g, gIdx) => `
                            <div class="adm-item">
                                <div class="adm-item-thumb"><img src="${esc(g.src)}" alt=""></div>
                                <div class="adm-item-body">
                                    <div style="font-size:0.8rem;">${esc(g.caption.en || '')}</div>
                                    <div class="adm-item-actions">
                                        <button type="button" class="btn btn-sm" style="background:var(--danger-soft);color:var(--danger);" data-tm-del="${mIdx}:${gIdx}">Delete</button>
                                    </div>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `).join('');

            // Certs
            $('#admCertsGrid').innerHTML = DATA.certifications.map((c, i) => `
                <div class="adm-item">
                    <div class="adm-item-thumb"><img src="${esc(c.src)}" alt=""></div>
                    <div class="adm-item-body">
                        <div style="font-size:0.82rem;font-weight:700;">${esc(c.title.en)}</div>
                        <div class="adm-item-actions">
                            <button type="button" class="btn btn-outline btn-sm" data-c-edit="${i}">Edit</button>
                            <button type="button" class="btn btn-sm" style="background:var(--danger-soft);color:var(--danger);" data-c-del="${i}">Delete</button>
                        </div>
                    </div>
                </div>
            `).join('');

            // Cases
            $('#admCasesList').innerHTML = DATA.beneficiaries.map((b, i) => `
                <div class="adm-list-row">
                    <img src="${esc(b.photo)}" alt="">
                    <div>
                        <strong style="display:block;font-size:1rem;">${esc(b.name.en)}</strong>
                        <span style="font-size:0.84rem;color:var(--ink-soft);">${esc(b.aid.en)} • LKR ${esc(b.amount)} • ${esc(b.location.en)}</span>
                    </div>
                    <div style="display:flex;gap:0.45rem;">
                        <button type="button" class="btn btn-outline btn-sm" data-b-edit="${i}">Edit</button>
                        <button type="button" class="btn btn-sm" style="background:var(--danger-soft);color:var(--danger);" data-b-del="${i}">Delete</button>
                    </div>
                </div>
            `).join('');
        }

        function editMediaModal(title, obj, allowVideo, onApply) {
            openModal(title, `
                ${allowVideo ? `<div class="form-field"><label>Type</label><select id="mmType" class="form-select"><option value="image" ${obj.type!=='video'?'selected':''}>Photo</option><option value="video" ${obj.type==='video'?'selected':''}>Video</option></select></div>` : ''}
                <div class="form-field"><label>Upload File</label><input type="file" id="mmFile" class="form-input" accept="${allowVideo?'image/*,video/*':'image/*'}"></div>
                <div class="form-field"><label>Path / URL</label><input id="mmSrc" class="form-input" value="${esc(obj.src||'')}"></div>
                <div class="form-field"><label>Title / Caption (EN)</label><input id="mmEn" class="form-input" value="${esc(obj.cap.en||'')}"></div>
                <div class="form-row">
                    <div class="form-field"><label>සිංහල</label><input id="mmSi" class="form-input" value="${esc(obj.cap.si||'')}"></div>
                    <div class="form-field"><label>தமிழ்</label><input id="mmTa" class="form-input" value="${esc(obj.cap.ta||'')}"></div>
                </div>
                <div class="editor-actions"><button type="button" class="btn btn-emerald btn-sm" id="mmSave">Apply</button></div>
            `, body => {
                $('#mmFile', body).onchange = async e => {
                    const f = e.target.files[0]; if (!f) return;
                    toast('Uploading...');
                    try {
                        const res = await uploadFile(f);
                        $('#mmSrc', body).value = res.url;
                        if ($('#mmType', body)) $('#mmType', body).value = res.kind;
                        toast('Uploaded!');
                    } catch (err) { toast(err.message); }
                };
                $('#mmSave', body).onclick = () => {
                    onApply({
                        type: $('#mmType', body) ? $('#mmType', body).value : 'image',
                        src: $('#mmSrc', body).value.trim(),
                        cap: { en: $('#mmEn', body).value.trim(), si: $('#mmSi', body).value.trim(), ta: $('#mmTa', body).value.trim() }
                    });
                    closeModal(); renderAdmin(); toast('Updated — click Save All Changes.');
                };
            });
        }

        // Inputs sync
        const syncMap = [
            ['#inpHeroImg', v => DATA.meta.heroImage = v],
            ['#inpLogo', v => DATA.meta.logo = v],
            ['#inpPartnerLogo', v => DATA.meta.partnerLogo = v],
            ['#inpPhone', v => { DATA.contact.phone = v; DATA.contact.phoneLink = v.replace(/\s+/g,''); }],
            ['#inpEmail', v => DATA.contact.email = v],
            ['#inpWa', v => DATA.meta.whatsappNumber = v],
            ['#inpAddrEn', v => DATA.contact.address.en = v],
            ['#inpAddrSi', v => DATA.contact.address.si = v],
            ['#inpAddrTa', v => DATA.contact.address.ta = v],
            ['#inpBankAccName', v => DATA.bank.accountName = v],
            ['#inpBankAccNo', v => DATA.bank.accountNumber = v],
            ['#inpBankEn', v => DATA.bank.bankName.en = v],
            ['#inpBankSi', v => DATA.bank.bankName.si = v],
            ['#inpBankTa', v => DATA.bank.bankName.ta = v],
        ];
        syncMap.forEach(([sel, fn]) => $(sel).oninput = e => fn(e.target.value));

        $$('[data-upload-target]').forEach(inp => {
            inp.onchange = async () => {
                const f = inp.files[0]; if (!f) return;
                toast('Uploading...');
                try {
                    const res = await uploadFile(f);
                    const [a, b] = inp.dataset.uploadTarget.split('.');
                    DATA[a][b] = res.url;
                    renderAdmin();
                    toast('Uploaded! Click Save All Changes.');
                } catch (err) { toast(err.message); }
            };
        });

        document.addEventListener('click', e => {
            const b = e.target.closest('button'); if (!b) return;
            if (b.dataset.mEdit !== undefined) {
                const i = Number(b.dataset.mEdit), m = DATA.media[i];
                editMediaModal('Edit Photo / Video', { type: m.type, src: m.src, cap: m.caption }, true, r => {
                    DATA.media[i] = { ...m, type: r.type, src: r.src, caption: r.cap };
                });
            } else if (b.dataset.mDel !== undefined && confirm('Delete this media item?')) {
                DATA.media.splice(Number(b.dataset.mDel), 1); renderAdmin();
            } else if (b.dataset.tmAdd !== undefined) {
                const mIdx = Number(b.dataset.tmAdd);
                editMediaModal('Add Team Gallery Photo', { type: 'image', src: '', cap: { en:'', si:'', ta:'' } }, false, r => {
                    DATA.team[mIdx].gallery.push({ id: 'tp' + Date.now(), src: r.src, caption: r.cap });
                });
            } else if (b.dataset.tmDel !== undefined && confirm('Delete photo?')) {
                const [mIdx, gIdx] = b.dataset.tmDel.split(':').map(Number);
                DATA.team[mIdx].gallery.splice(gIdx, 1); renderAdmin();
            } else if (b.dataset.cEdit !== undefined) {
                const i = Number(b.dataset.cEdit), c = DATA.certifications[i];
                editMediaModal('Edit Certificate', { type: 'image', src: c.src, cap: c.title }, false, r => {
                    DATA.certifications[i] = { ...c, src: r.src, title: r.cap };
                });
            } else if (b.dataset.cDel !== undefined && confirm('Delete certificate?')) {
                DATA.certifications.splice(Number(b.dataset.cDel), 1); renderAdmin();
            } else if (b.dataset.bDel !== undefined && confirm('Delete beneficiary case?')) {
                DATA.beneficiaries.splice(Number(b.dataset.bDel), 1); renderAdmin();
            } else if (b.dataset.bEdit !== undefined) {
                openCaseModal(Number(b.dataset.bEdit));
            }
        });

        function openCaseModal(idx) {
            const isNew = idx === null;
            const c = isNew ? { id: String(Date.now()), photo: '', phone: '', amount: '', date: new Date().toISOString().slice(0,10), name:{en:'',si:'',ta:''}, aid:{en:'',si:'',ta:''}, location:{en:'',si:'',ta:''}, story:{en:'',si:'',ta:''} } : DATA.beneficiaries[idx];
            openModal(isNew ? 'Add Beneficiary' : 'Edit Beneficiary', `
                <div class="form-field"><label>Upload Photo</label><input type="file" id="cmFile" class="form-input" accept="image/*"><input id="cmPhoto" class="form-input" style="margin-top:6px;" value="${esc(c.photo)}"></div>
                <div class="form-row"><div class="form-field"><label>Amount (LKR)</label><input id="cmAmt" class="form-input" value="${esc(c.amount)}"></div><div class="form-field"><label>Phone</label><input id="cmPh" class="form-input" value="${esc(c.phone)}"></div></div>
                <div class="tri-grid"><div class="form-field"><label>Name EN</label><input id="cmNEn" class="form-input" value="${esc(c.name.en)}"></div><div class="form-field"><label>Name SI</label><input id="cmNSi" class="form-input" value="${esc(c.name.si)}"></div><div class="form-field"><label>Name TA</label><input id="cmNTa" class="form-input" value="${esc(c.name.ta)}"></div></div>
                <div class="tri-grid"><div class="form-field"><label>Aid EN</label><input id="cmAEn" class="form-input" value="${esc(c.aid.en)}"></div><div class="form-field"><label>Aid SI</label><input id="cmASi" class="form-input" value="${esc(c.aid.si)}"></div><div class="form-field"><label>Aid TA</label><input id="cmATa" class="form-input" value="${esc(c.aid.ta)}"></div></div>
                <div class="tri-grid"><div class="form-field"><label>Location EN</label><input id="cmLEn" class="form-input" value="${esc(c.location.en)}"></div><div class="form-field"><label>Location SI</label><input id="cmLSi" class="form-input" value="${esc(c.location.si)}"></div><div class="form-field"><label>Location TA</label><input id="cmLTa" class="form-input" value="${esc(c.location.ta)}"></div></div>
                <div class="form-field"><label>Story (EN)</label><textarea id="cmSEn" class="form-textarea">${esc(c.story.en)}</textarea></div>
                <div class="form-field"><label>Story (SI)</label><textarea id="cmSSi" class="form-textarea">${esc(c.story.si)}</textarea></div>
                <div class="form-field"><label>Story (TA)</label><textarea id="cmSTa" class="form-textarea">${esc(c.story.ta)}</textarea></div>
                <div class="editor-actions"><button type="button" class="btn btn-emerald btn-sm" id="cmSave">Apply</button></div>
            `, body => {
                $('#cmFile', body).onchange = async e => {
                    const f = e.target.files[0]; if (!f) return;
                    try { const res = await uploadFile(f); $('#cmPhoto', body).value = res.url; toast('Uploaded!'); } catch (err) { toast(err.message); }
                };
                $('#cmSave', body).onclick = () => {
                    const updated = {
                        ...c, photo: $('#cmPhoto', body).value.trim(), amount: $('#cmAmt', body).value.trim(), phone: $('#cmPh', body).value.trim(),
                        name: { en: $('#cmNEn', body).value.trim(), si: $('#cmNSi', body).value.trim(), ta: $('#cmNTa', body).value.trim() },
                        aid: { en: $('#cmAEn', body).value.trim(), si: $('#cmASi', body).value.trim(), ta: $('#cmATa', body).value.trim() },
                        location: { en: $('#cmLEn', body).value.trim(), si: $('#cmLSi', body).value.trim(), ta: $('#cmLTa', body).value.trim() },
                        story: { en: $('#cmSEn', body).value.trim(), si: $('#cmSSi', body).value.trim(), ta: $('#cmSTa', body).value.trim() }
                    };
                    if (isNew) DATA.beneficiaries.unshift(updated); else DATA.beneficiaries[idx] = updated;
                    closeModal(); renderAdmin(); toast('Updated — click Save All Changes.');
                };
            });
        }

        $('#admAddMediaBtn').onclick = () => editMediaModal('Upload Photo / Video', { type:'image', src:'', cap:{en:'',si:'',ta:''} }, true, r => {
            DATA.media.unshift({ id: 'm' + Date.now(), type: r.type, src: r.src, caption: r.cap });
        });
        $('#admAddCertBtn').onclick = () => editMediaModal('Add Certificate', { type:'image', src:'', cap:{en:'',si:'',ta:''} }, false, r => {
            DATA.certifications.push({ id: 'c' + Date.now(), src: r.src, title: r.cap });
        });
        $('#admAddCaseBtn').onclick = () => openCaseModal(null);
        $('#saveAllBtn').onclick = saveAll;

        $('#secSaveBtn').onclick = async () => {
            const r = await fetch('api.php?action=change_password', {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF },
                body: JSON.stringify({ username: $('#secUser').value.trim(), new_password: $('#secPass').value })
            });
            const j = await r.json();
            if (r.ok && j.ok) { $('#secPass').value = ''; toast('Credentials updated!'); } else toast(j.error || 'Error');
        };

        $('#admExportBtn').onclick = () => {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([JSON.stringify(DATA, null, 2)], { type: 'application/json' }));
            a.download = 'site-data.json'; a.click();
        };

        $('#admResetBtn').onclick = async () => {
            if (!confirm('Restore all text, photos, and videos back to the factory default?')) return;
            const r = await fetch('api.php?action=reset', { method: 'POST', headers: { 'X-CSRF-Token': CSRF } });
            const j = await r.json();
            if (r.ok && j.ok) { DATA = j.data; renderAdmin(); toast('Restored default data.'); } else toast(j.error || 'Failed');
        };

        renderAdmin();
    </script>
</body>
</html>
