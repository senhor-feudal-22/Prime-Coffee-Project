(() => {
  const ENDPOINT = 'public/daily_claim.php'; // Ajuste se precisar: '/ProgramaTCC/public/daily_claim.php'
  const openBtn = document.getElementById('openDailyBonusBtn');
  const modal = document.getElementById('dailyBonusModal');
  const backdrop = document.getElementById('dbBackdrop');
  const closeBtn = document.getElementById('dbCloseBtn');
  const streakCountEl = document.getElementById('streakCount');
  const streakBarsEl = document.getElementById('streakBars');
  const rewardImageEl = document.getElementById('rewardImage');
  const rewardNameEl = document.getElementById('rewardName');
  const rewardDescEl = document.getElementById('rewardDesc');
  const claimBtn = document.getElementById('claimBtn');
  const claimStatus = document.getElementById('claimStatus');
  const nextResetEl = document.getElementById('nextReset');

  const STREAK_DISPLAY_DAYS = 7; // mostra 7 barras

  function openModal() {
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    // lock scroll
    document.documentElement.style.overflow = 'hidden';
    document.body.style.overflow = 'hidden';
    // fetch status
    fetchStatus();
    // focus management
    claimBtn.focus();
    document.addEventListener('keydown', escHandler);
  }

  function closeModal() {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.documentElement.style.overflow = '';
    document.body.style.overflow = '';
    document.removeEventListener('keydown', escHandler);
  }

  function escHandler(e) {
    if (e.key === 'Escape') closeModal();
  }

  backdrop.addEventListener('click', (e) => {
    if (e.target === backdrop) closeModal();
  });
  closeBtn.addEventListener('click', closeModal);
  openBtn.addEventListener('click', openModal);

  async function fetchStatus() {
    // GET request to retrieve current status
    try {
      claimBtn.disabled = true;
      claimStatus.textContent = 'Carregando...';
      const res = await fetch(ENDPOINT + '?action=status', {
        method: 'GET',
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' }
      });
      if (!res.ok) throw new Error('Falha na requisição: ' + res.status);
      const data = await res.json();
      if (!data || typeof data !== 'object') throw new Error('Resposta inválida do servidor');

      updateUIFromStatus(data);
    } catch (err) {
      console.error(err);
      claimStatus.textContent = 'Erro ao carregar. Tente novamente.';
      claimBtn.disabled = true;
    }
  }

  function updateUIFromStatus(payload) {
    const { success, streak_count, last_claim_date, next_reset_date, claimed_today, reward } = payload;
    streakCountEl.textContent = Number(streak_count || 0);

    // build streak bars
    streakBarsEl.innerHTML = '';
    const filled = Math.min(Number(streak_count || 0), STREAK_DISPLAY_DAYS);
    for (let i = 0; i < STREAK_DISPLAY_DAYS; i++) {
      const bar = document.createElement('div');
      bar.className = 'streak-bar' + (i < filled ? ' filled' : '');
      streakBarsEl.appendChild(bar);
    }

    // render reward
    if (reward && reward.name) {
      rewardNameEl.textContent = reward.name;
      rewardDescEl.textContent = reward.desc || '';
      if (reward.image) {
        rewardImageEl.innerHTML = '';
        const img = document.createElement('img');
        img.src = reward.image;
        img.alt = reward.name;
        rewardImageEl.appendChild(img);
      } else {
        rewardImageEl.innerHTML = '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,0.06)" stroke-width="2"/><text x="12" y="15" text-anchor="middle" fill="#9a9aa0" font-size="11">EMOTE</text></svg>';
      }
    } else {
      rewardNameEl.textContent = 'Emote do Dia';
      rewardDescEl.textContent = 'Abra para ver o prêmio.';
      rewardImageEl.innerHTML = '';
    }

    // next reset
    nextResetEl.textContent = next_reset_date || '--';

    // claim button state
    if (claimed_today) {
      claimBtn.disabled = true;
      claimBtn.textContent = 'Resgatado';
      claimStatus.textContent = 'Você já resgatou o bônus de hoje.';
    } else {
      claimBtn.disabled = false;
      claimBtn.textContent = 'Resgatar';
      claimStatus.textContent = `Resgaste para manter sua streak de ${streak_count || 0} dia(s).`;
    }
  }

  // Claim flow
  claimBtn.addEventListener('click', async () => {
    try {
      claimBtn.disabled = true;
      claimBtn.textContent = 'Resgatando...';
      claimStatus.textContent = 'Aguarde...';

      const res = await fetch(ENDPOINT, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' },
        body: new URLSearchParams({ action: 'claim' })
      });

      const json = await res.json();

      if (!res.ok || !json) {
        throw new Error((json && json.message) ? json.message : 'Erro desconhecido');
      }

      if (json.success) {
        // Atualiza UI: botão "Resgatado", incrementar streak visual
        claimBtn.disabled = true;
        claimBtn.textContent = 'Resgatado';
        claimStatus.textContent = json.message || 'Bônus resgatado!';
        // atualizar streak e reward mostrados
        updateUIFromStatus(json);
      } else {
        // erro (ex: já resgatado)
        claimStatus.textContent = json.message || 'Não foi possível resgatar.';
        claimBtn.disabled = true;
        claimBtn.textContent = json.claimed_today ? 'Resgatado' : 'Resgatar';
      }
    } catch (err) {
      console.error('Erro ao resgatar:', err);
      claimStatus.textContent = err.message || 'Erro ao resgatar.';
      claimBtn.disabled = false;
      claimBtn.textContent = 'Resgatar';
    }
  });

})();