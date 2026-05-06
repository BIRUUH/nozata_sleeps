import './bootstrap';

const categoryColorMap = {
    Excellent: '#72d3c9',
    Good: '#98c8ff',
    Fair: '#e6c28c',
    Poor: '#d98ca2',
    Critical: '#bd6b7f',
};

const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
const SLEEP_SOUND_STATE_KEY = 'nozata_sleep_sound_enabled';
const SLEEP_SOUND_CONFIG_KEY = 'nozata_sleep_sound_config';

const runScoreRingAnimation = () => {
    const ring = document.querySelector('[data-score-ring]');
    if (!ring) return;

    const target = clamp(parseInt(ring.dataset.scoreTarget || '0', 10), 0, 100);
    const category = ring.dataset.scoreCategory || 'Fair';
    const color = categoryColorMap[category] || categoryColorMap.Fair;
    const valueEl = ring.querySelector('[data-score-value]');

    ring.style.setProperty('--ring-color', color);

    const durationMs = 1200;
    const startTime = performance.now();

    const animate = (time) => {
        const progress = clamp((time - startTime) / durationMs, 0, 1);
        const score = Math.round(target * progress);
        const deg = Math.round((score / 100) * 360);
        ring.style.background = `conic-gradient(${color} ${deg}deg, rgba(255,255,255,0.08) ${deg}deg)`;
        if (valueEl) valueEl.textContent = `${score}`;

        if (progress < 1) {
            requestAnimationFrame(animate);
        }
    };

    requestAnimationFrame(animate);
};

const runTrendChart = () => {
    const chart = document.querySelector('[data-trend-chart]');
    if (!chart) return;

    let trend = [];
    try {
        trend = JSON.parse(chart.dataset.trend || '[]');
    } catch {
        trend = [];
    }

    if (!Array.isArray(trend) || trend.length === 0) return;

    const width = 620;
    const height = 180;
    const padding = 22;
    const maxScore = 100;
    const stepX = (width - padding * 2) / (trend.length - 1 || 1);

    const points = trend.map((item, index) => {
        const x = padding + index * stepX;
        const y = height - padding - (clamp(item.score || 0, 0, maxScore) / maxScore) * (height - padding * 2);
        return { x, y, ...item };
    });

    const pathD = points
        .map((point, index) => `${index === 0 ? 'M' : 'L'}${point.x},${point.y}`)
        .join(' ');

    const circles = points
        .map((point) => {
            const className = point.is_today ? 'today-dot' : '';
            const r = point.is_today ? 6 : 4;
            return `<circle cx="${point.x}" cy="${point.y}" r="${r}" class="${className}" fill="rgba(173,179,255,0.78)" />`;
        })
        .join('');

    chart.innerHTML = `
        <svg viewBox="0 0 ${width} ${height}" class="trend-svg" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="lineGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#98c8ff" />
                    <stop offset="100%" stop-color="#8f94ff" />
                </linearGradient>
            </defs>
            <polyline points="${points.map((p) => `${p.x},${height - padding}`).join(' ')}" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="1" />
            <path d="${pathD}" fill="none" stroke="url(#lineGradient)" stroke-width="3.6" stroke-linecap="round" />
            ${circles}
        </svg>
    `;
};

const runSleepOverlay = () => {
    const overlay = document.querySelector('[data-sleep-overlay]');
    if (!overlay) return;

    const startForms = document.querySelectorAll('[data-start-sleep-form]');
    const stopForms = document.querySelectorAll('[data-stop-sleep-form], form[action*="/sleep-sessions/stop"]');

    startForms.forEach((startForm) => {
        startForm.addEventListener('submit', () => {
            sessionStorage.setItem('nozata_autoplay_sound', '1');
            localStorage.setItem(SLEEP_SOUND_STATE_KEY, '1');
            overlay.classList.add('active');
        });
    });

    stopForms.forEach((stopForm) => {
        stopForm.addEventListener('submit', () => {
            localStorage.setItem(SLEEP_SOUND_STATE_KEY, '0');
            localStorage.removeItem(SLEEP_SOUND_CONFIG_KEY);
            sessionStorage.removeItem('nozata_autoplay_sound');
        });
    });

    if (document.body.dataset.startSleepFx === '1') {
        overlay.classList.add('active');
        setTimeout(() => overlay.classList.remove('active'), 1800);
    }
};

const runPersistentSleepSound = () => {
    const configNode = document.querySelector('[data-sleep-sound-config]');
    const shouldAutoplay = sessionStorage.getItem('nozata_autoplay_sound') === '1';
    const shouldResume = localStorage.getItem(SLEEP_SOUND_STATE_KEY) === '1';

    let config = null;
    try {
        config = configNode ? JSON.parse(configNode.dataset.sound || 'null') : null;
    } catch {
        config = null;
    }

    if (!config || !config.src) {
        localStorage.removeItem(SLEEP_SOUND_CONFIG_KEY);
        localStorage.setItem(SLEEP_SOUND_STATE_KEY, '0');
        if (!shouldAutoplay) {
            return;
        }
    }

    if (!shouldAutoplay && !shouldResume) return;

    const soundSrc = config?.src;
    if (!soundSrc) return;

    const targetVolume = clamp(parseFloat(String(config.volume ?? 0.7)), 0, 1);
    const fadeSeconds = clamp(parseInt(String(config.fade_seconds ?? 3), 10), 1, 10);

    const fadeAudio = (audio, from, to, seconds) =>
        new Promise((resolve) => {
            const steps = 24;
            const interval = (seconds * 1000) / steps;
            let step = 0;
            audio.volume = from;

            const timer = setInterval(() => {
                step += 1;
                audio.volume = clamp(from + ((to - from) * step) / steps, 0, 1);
                if (step >= steps) {
                    clearInterval(timer);
                    resolve();
                }
            }, interval);
        });

    const audio = new Audio(soundSrc);
    audio.loop = true;
    audio.volume = 0;

    const renderResumeButton = () => {
        if (document.querySelector('[data-resume-sleep-sound]')) return;
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'button secondary';
        button.textContent = 'Lanjutkan Sound Tidur';
        button.setAttribute('data-resume-sleep-sound', '1');
        button.style.position = 'fixed';
        button.style.bottom = '16px';
        button.style.right = '16px';
        button.style.zIndex = '120';

        button.addEventListener('click', async () => {
            try {
                await audio.play();
                await fadeAudio(audio, 0, targetVolume, fadeSeconds);
                localStorage.setItem(SLEEP_SOUND_STATE_KEY, '1');
                localStorage.setItem(SLEEP_SOUND_CONFIG_KEY, JSON.stringify(config));
                button.remove();
            } catch {}
        });

        document.body.appendChild(button);
    };

    audio.play()
        .then(async () => {
            await fadeAudio(audio, 0, targetVolume, fadeSeconds);
            localStorage.setItem(SLEEP_SOUND_STATE_KEY, '1');
            localStorage.setItem(SLEEP_SOUND_CONFIG_KEY, JSON.stringify(config));
            sessionStorage.removeItem('nozata_autoplay_sound');
        })
        .catch(() => {
            sessionStorage.removeItem('nozata_autoplay_sound');
            renderResumeButton();
        });
};

const runSoundPreview = () => {
    const previewButtons = document.querySelectorAll('[data-sound-preview]');
    if (!previewButtons.length) return;

    let activeAudio = null;
    let activeButton = null;
    let activeTimerId = null;

    const fadeAudio = (audio, from, to, seconds) =>
        new Promise((resolve) => {
            const steps = 20;
            const intervalMs = (seconds * 1000) / steps;
            let currentStep = 0;
            audio.volume = from;

            const timer = setInterval(() => {
                currentStep += 1;
                const value = from + ((to - from) * currentStep) / steps;
                audio.volume = clamp(value, 0, 1);
                if (currentStep >= steps) {
                    clearInterval(timer);
                    resolve();
                }
            }, intervalMs);
        });

    const stopActivePreview = async (fadeSeconds = 1) => {
        if (activeTimerId) {
            clearTimeout(activeTimerId);
            activeTimerId = null;
        }

        const audioToStop = activeAudio;
        const buttonToReset = activeButton;

        activeAudio = null;
        activeButton = null;

        if (buttonToReset) {
            buttonToReset.textContent = buttonToReset.dataset.previewLabel || 'Preview';
        }

        if (!audioToStop) return;

        await fadeAudio(audioToStop, audioToStop.volume, 0, fadeSeconds);
        audioToStop.pause();
        audioToStop.currentTime = 0;
    };

    previewButtons.forEach((button) => {
        const defaultLabel = button.dataset.previewLabel || button.textContent.trim() || 'Preview';
        button.dataset.previewLabel = defaultLabel;

        button.addEventListener('click', async () => {
            const src = button.dataset.soundPreview;
            const timerSeconds = parseInt(button.dataset.timerSeconds || '30', 10);
            if (!src) return;

            if (activeAudio && activeButton === button) {
                await stopActivePreview(1);
                return;
            }

            if (activeAudio) {
                await stopActivePreview(1);
            }

            const audio = new Audio(src);
            audio.loop = true;
            audio.volume = 0;

            activeAudio = audio;
            activeButton = button;
            button.textContent = 'Stop';

            const played = await audio.play().then(() => true).catch(() => false);
            if (!played) {
                await stopActivePreview(0.2);
                return;
            }

            await fadeAudio(audio, 0, 0.75, 3);

            activeTimerId = setTimeout(async () => {
                if (activeAudio === audio) {
                    await stopActivePreview(2);
                }
            }, timerSeconds * 1000);
        });
    });
};

const runAlarmScheduler = () => {
    const configNode = document.querySelector('[data-alarm-config]');
    if (!configNode) return;

    let alarms = [];
    try {
        alarms = JSON.parse(configNode.dataset.alarms || '[]');
    } catch {
        alarms = [];
    }

    if (!Array.isArray(alarms) || alarms.length === 0) return;

    const timezone = configNode.dataset.timezone || Intl.DateTimeFormat().resolvedOptions().timeZone;
    const weekdayMap = {
        Sun: 0,
        Mon: 1,
        Tue: 2,
        Wed: 3,
        Thu: 4,
        Fri: 5,
        Sat: 6,
    };

    const getNowByTimezone = () => {
        const parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: timezone,
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            weekday: 'short',
            hour12: false,
        }).formatToParts(new Date());

        const values = {};
        parts.forEach((part) => {
            values[part.type] = part.value;
        });

        const day = weekdayMap[values.weekday] ?? null;
        return {
            day,
            hourMinute: `${values.hour}:${values.minute}`,
            dateKey: `${values.year}-${values.month}-${values.day}`,
        };
    };

    const normalizeTime = (timeValue) => {
        if (typeof timeValue !== 'string') return '';
        return timeValue.trim().slice(0, 5);
    };

    const fadeAudio = (audio, from, to, seconds) =>
        new Promise((resolve) => {
            if (!audio) {
                resolve();
                return;
            }

            const steps = 24;
            const duration = Math.max(0.1, seconds) * 1000;
            const interval = duration / steps;
            let step = 0;
            audio.volume = clamp(from, 0, 1);

            const timer = setInterval(() => {
                step += 1;
                const volume = from + ((to - from) * step) / steps;
                audio.volume = clamp(volume, 0, 1);

                if (step >= steps) {
                    clearInterval(timer);
                    resolve();
                }
            }, interval);
        });

    let alarmOverlay = null;
    let overlayTitle = null;
    let overlayDesc = null;
    let overlayMeta = null;
    let snoozeButton = null;
    let playButton = null;

    let activeAudio = null;
    let activeAlarm = null;
    let currentDateKey = null;

    const triggeredKeys = new Set();
    const snoozePlans = new Map();
    const snoozeCounts = new Map();

    const ensureOverlay = () => {
        if (alarmOverlay) return;

        alarmOverlay = document.createElement('div');
        alarmOverlay.className = 'alarm-overlay';
        alarmOverlay.innerHTML = `
            <div class="alarm-panel">
                <p class="alarm-kicker">NozataSleep Alarm</p>
                <h3 class="alarm-title"></h3>
                <p class="alarm-desc"></p>
                <p class="alarm-meta"></p>
                <div class="alarm-actions">
                    <button type="button" class="button primary" data-alarm-stop>Stop</button>
                    <button type="button" class="button secondary" data-alarm-snooze>Snooze 5m</button>
                    <button type="button" class="button ghost" data-alarm-play hidden>Putar Alarm</button>
                </div>
            </div>
        `;

        document.body.appendChild(alarmOverlay);

        overlayTitle = alarmOverlay.querySelector('.alarm-title');
        overlayDesc = alarmOverlay.querySelector('.alarm-desc');
        overlayMeta = alarmOverlay.querySelector('.alarm-meta');
        snoozeButton = alarmOverlay.querySelector('[data-alarm-snooze]');
        playButton = alarmOverlay.querySelector('[data-alarm-play]');

        const stopButton = alarmOverlay.querySelector('[data-alarm-stop]');
        stopButton?.addEventListener('click', async () => {
            await stopAlarm();
        });

        snoozeButton?.addEventListener('click', async () => {
            if (!activeAlarm) return;

            const alarmId = Number(activeAlarm.id);
            const currentCount = snoozeCounts.get(alarmId) ?? 0;
            const maxSnooze = Number(activeAlarm.max_snooze ?? 0);

            if (currentCount >= maxSnooze) {
                if (overlayMeta) {
                    overlayMeta.textContent = 'Batas snooze tercapai untuk alarm ini.';
                }
                return;
            }

            snoozeCounts.set(alarmId, currentCount + 1);
            snoozePlans.set(alarmId, Date.now() + 5 * 60 * 1000);
            await stopAlarm();
        });

        playButton?.addEventListener('click', async () => {
            if (!activeAlarm) return;
            await playAlarmAudio(activeAlarm);
        });
    };

    const showOverlay = (alarm, reason = 'alarm') => {
        ensureOverlay();
        if (!alarmOverlay || !overlayTitle || !overlayDesc || !overlayMeta || !snoozeButton || !playButton) return;

        alarmOverlay.classList.add('active');
        overlayTitle.textContent = alarm.label || 'Wake Up';
        overlayDesc.textContent = reason === 'snooze'
            ? 'Snooze selesai. Saatnya bangun perlahan.'
            : 'Waktu alarm telah tiba.';

        const count = snoozeCounts.get(Number(alarm.id)) ?? 0;
        const max = Number(alarm.max_snooze ?? 0);
        overlayMeta.textContent = `Snooze: ${count}/${max}.`;

        snoozeButton.disabled = count >= max;
        playButton.hidden = true;
    };

    const hideOverlay = () => {
        if (!alarmOverlay) return;
        alarmOverlay.classList.remove('active');
    };

    const stopAlarm = async () => {
        if (activeAudio) {
            await fadeAudio(activeAudio, activeAudio.volume, 0, 1.2);
            activeAudio.pause();
            activeAudio.currentTime = 0;
        }

        activeAudio = null;
        activeAlarm = null;
        hideOverlay();
    };

    const playAlarmAudio = async (alarm) => {
        const source = (alarm?.sound_url || '').trim();
        if (!source) return false;

        if (activeAudio) {
            await fadeAudio(activeAudio, activeAudio.volume, 0, 0.6);
            activeAudio.pause();
            activeAudio.currentTime = 0;
        }

        const audio = new Audio(source);
        audio.loop = true;
        audio.volume = 0;

        activeAudio = audio;

        try {
            await audio.play();
            await fadeAudio(audio, 0, 0.92, 3);
            return true;
        } catch {
            return false;
        }
    };

    const triggerAlarm = async (alarm, reason = 'alarm') => {
        activeAlarm = alarm;
        showOverlay(alarm, reason);

        const played = await playAlarmAudio(alarm);
        if (!played && overlayMeta && playButton) {
            overlayMeta.textContent = 'Klik "Putar Alarm" jika browser memblokir autoplay.';
            playButton.hidden = false;
        }
    };

    const isDayMatch = (alarmDayList, dayNow) => {
        if (!Array.isArray(alarmDayList) || alarmDayList.length === 0) {
            return true;
        }

        const normalized = alarmDayList.map((day) => Number(day)).filter((day) => Number.isInteger(day) && day >= 0 && day <= 6);
        return normalized.includes(dayNow);
    };

    const tick = () => {
        const now = getNowByTimezone();
        if (now.day === null) return;

        if (currentDateKey && currentDateKey !== now.dateKey) {
            triggeredKeys.clear();
            snoozeCounts.clear();
        }
        currentDateKey = now.dateKey;

        alarms.forEach((alarm) => {
            if (!alarm || !alarm.is_active) return;

            const wakeTime = normalizeTime(alarm.wake_time);
            if (!wakeTime) return;
            if (!isDayMatch(alarm.days, now.day)) return;

            const triggerKey = `${alarm.id}:${now.dateKey}:${wakeTime}`;
            if (now.hourMinute === wakeTime && !triggeredKeys.has(triggerKey)) {
                triggeredKeys.add(triggerKey);
                void triggerAlarm(alarm, 'alarm');
            }

            const snoozeAt = snoozePlans.get(Number(alarm.id));
            if (snoozeAt && Date.now() >= snoozeAt) {
                snoozePlans.delete(Number(alarm.id));
                void triggerAlarm(alarm, 'snooze');
            }
        });
    };

    tick();
    setInterval(tick, 1000);
};

const initPage = () => {
    const page = document.querySelector('[data-page-content]');
    if (page) page.classList.add('page-transition');

    runSleepOverlay();
    runPersistentSleepSound();
    runScoreRingAnimation();
    runTrendChart();
    runSoundPreview();
    runAlarmScheduler();
};

document.addEventListener('DOMContentLoaded', initPage);

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
