const apiForm = document.querySelector('#api-form');
const apiList = document.querySelector('#api-list');
const apiLevel = document.querySelector('#api-level');
const apiReload = document.querySelector('#api-reload');

let news = [];
let csrfToken = '';
let busy = false;

function setBusy(state) {
    busy = state;
    apiReload.disabled = state;
    apiForm.querySelectorAll('input, textarea, select, button').forEach(el => {
        el.disabled = state;
    });
}

async function apiRequest(payload) {
    const options = payload === undefined ? {} : {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify(payload)
    };
    let res;
    try {
        res = await fetch('api-news.php', options);
    } catch {
        throw new Error('Ошибка сети: не удалось связаться с сервером.');
    }
    let data;
    try {
        data = await res.json();
    } catch {
        throw new Error('Сервер вернул некорректный JSON.');
    }
    if (!res.ok) {
        throw new Error(data.error || `Ошибка HTTP ${res.status}`);
    }
    return data;
}

function renderNews() {
    apiForm.hidden = csrfToken === '';
    apiList.replaceChildren();
    if (news.length === 0) {
        const p = document.createElement('p');
        p.textContent = 'Список новостей пуст.';
        apiList.append(p);
        return;
    }
    for (const item of news) {
        const card = document.createElement('article');
        card.className = 'card';

        const badge = document.createElement('span');
        badge.className = 'tag';
        badge.textContent = `Уровень: ${item.level}`;

        const title = document.createElement('h3');
        title.textContent = item.title;

        const meta = document.createElement('p');
        meta.className = 'meta';
        meta.textContent = item.created_at;

        const desc = document.createElement('p');
        desc.textContent = item.content;

        card.append(badge, title, meta, desc);

        if (csrfToken !== '') {
            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.textContent = 'Удалить';
            delBtn.addEventListener('click', async () => {
                if (busy || !confirm('Удалить эту новость?')) return;
                setBusy(true);
                apiLevel.textContent = 'Удаление новости…';
                try {
                    const data = await apiRequest({ action: 'delete', id: item.id });
                    news = news.filter(t => Number(t.id) !== Number(data.deleted));
                    renderNews();
                    apiLevel.textContent = 'Новость удалена.';
                } catch (err) {
                    apiLevel.textContent = err.message;
                } finally {
                    setBusy(false);
                }
            });
            card.append(delBtn);
        }
        apiList.append(card);
    }
}

async function loadNews() {
    if (busy) return;
    setBusy(true);
    apiLevel.textContent = 'Загрузка новостей…';
    try {
        const data = await apiRequest();
        csrfToken = typeof data.csrf === 'string' ? data.csrf : '';
        news = Array.isArray(data.news) ? data.news : [];
        renderNews();
        apiLevel.textContent = `Загружено новостей: ${news.length}.`;
    } catch (err) {
        apiLevel.textContent = err.message;
    } finally {
        setBusy(false);
    }
}

apiForm.addEventListener('submit', async event => {
    event.preventDefault();
    if (busy) return;
    const fd = new FormData(apiForm);
    const payload = {
        action: 'create',
        title: fd.get('title'),
        level: fd.get('level'),
        content: fd.get('content')
    };
    setBusy(true);
    apiLevel.textContent = 'Отправка новости…';
    try {
        const data = await apiRequest(payload);
        news.unshift(data.item);
        renderNews();
        apiForm.reset();
        apiLevel.textContent = 'Новость добавлена.';
    } catch (err) {
        apiLevel.textContent = err.message;
    } finally {
        setBusy(false);
    }
});

apiReload.addEventListener('click', loadNews);
loadNews();
