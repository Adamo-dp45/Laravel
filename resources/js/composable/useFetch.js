import { watch, ref, markRaw } from "vue"

export function useFetch(url, options = {}) {
    const state = ref("loading")
    const data = ref(null)

    watch(url, (urlValue) => {
        fetch(urlValue, {
            ...options,
            headers: {
                Accept: "application/json",
                ...options.headers
            },
        })
        .then((r) => {
            if (r.ok) {
                return r.json()
            }
            throw new Error(
                "Impossible de charger les articles depuis le serveur"
            )
        })
        .then((v) => {
            data.value = v
            state.value = "idle"
        })
        .catch((e) => {
            state.value = "error"
        })
    }, { immediate: true }) // L'option immediate fait qu'il est lancer en même temps

    return {
        data,
        state,
    }
}
