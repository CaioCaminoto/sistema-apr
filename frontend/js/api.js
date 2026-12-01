(function () {
    'use strict';

    // Seleciona o ambiente local ou de producao.
    const BASE_URL =
        window.location.origin === 'http://127.0.0.1:5500'
            ? 'http://127.0.0.1:8000'
            : window.location.origin;
    const API_URL = `${BASE_URL}/api`;

    const METODOS_SEGUROS = ['GET', 'HEAD', 'OPTIONS'];

    // Configuracao compartilhada pelas requisicoes da API e do Sanctum.
    const OPCOES_SEGURAS = Object.freeze({
        mode: 'cors',
        credentials: 'include',
        redirect: 'error',
        cache: 'no-store'
    });

    /**
     * Recupera o valor de um cookie pelo nome.
     * Um cookie malformado e tratado como ausente.
     */
    function getCookie(nome) {
        const prefixo = `${nome}=`;
        const cookies = document.cookie.split(';');

        for (const cookie of cookies) {
            const valor = cookie.trim();

            if (valor.startsWith(prefixo)) {
                try {
                    return decodeURIComponent(
                        valor.substring(prefixo.length)
                    );
                } catch {
                    return null;
                }
            }
        }

        return null;
    }

    /**
     * Aceita apenas caminhos relativos dentro da API.
     * Valida a URL final antes de iniciar qualquer requisicao.
     */
    function construirUrl(endpoint) {
        if (
            typeof endpoint !== 'string' ||
            !endpoint.startsWith('/') ||
            endpoint.startsWith('//') ||
            /[\\#\x00-\x20\x7f]/.test(endpoint)
        ) {
            throw new Error('Endpoint invalido.');
        }

        const url = new URL(`${API_URL}${endpoint}`);

        if (
            url.origin !== BASE_URL ||
            !url.pathname.startsWith('/api/')
        ) {
            throw new Error('Endpoint invalido.');
        }

        return url;
    }

    /**
     * Inicializa a protecao CSRF do Laravel Sanctum.
     */
    async function initializeCsrf() {
        const response = await fetch(
            `${BASE_URL}/sanctum/csrf-cookie`,
            {
                method: 'GET',
                ...OPCOES_SEGURAS,
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        if (!response.ok) {
            throw new Error(
                'Nao foi possivel inicializar a sessao.'
            );
        }

        const csrfToken = getCookie('XSRF-TOKEN');

        if (!csrfToken) {
            throw new Error(
                'Cookie CSRF nao encontrado.'
            );
        }

        return csrfToken;
    }

    /**
     * Centraliza as requisicoes da API.
     */
    async function request(endpoint, options = {}) {
        const {
            redirectOnUnauthorized = true,
            ...fetchOptions
        } = options;

        // Valida o destino antes de obter o token CSRF.
        const url = construirUrl(endpoint);

        const method = (
            fetchOptions.method || 'GET'
        ).toUpperCase();

        const headers = new Headers(
            fetchOptions.headers || {}
        );

        headers.set('Accept', 'application/json');

        // Configura JSON sem interferir no boundary de FormData.
        if (
            fetchOptions.body &&
            !(fetchOptions.body instanceof FormData)
        ) {
            headers.set('Content-Type', 'application/json');
        }

        if (!METODOS_SEGUROS.includes(method)) {
            let csrfToken = getCookie('XSRF-TOKEN');

            const autenticacaoInicial = [
                '/api/login',
                '/api/register'
            ].includes(url.pathname);

            if (!csrfToken || autenticacaoInicial) {
                csrfToken = await initializeCsrf();
            }

            headers.set('X-XSRF-TOKEN', csrfToken);
        }

        // As opcoes de seguranca prevalecem sobre as do chamador.
        const response = await fetch(url, {
            ...fetchOptions,
            method,
            headers,
            ...OPCOES_SEGURAS
        });

        // Nao repete automaticamente operacoes que falharam.
        if (
            redirectOnUnauthorized &&
            (response.status === 401 || response.status === 419)
        ) {
            window.location.replace('index.html?session=expired');
        }

        return response;
    }

    // Mantem a interface utilizada pelas tres paginas.
    window.AprApi = Object.freeze({
        request,
        initializeCsrf
    });
})();