import { computed } from "vue";
import { storeModuleFactory } from "../../services/store.ts";
import { getRequest } from "../../services/http/index.js";

export interface User {
    'id': number,
    'first_name': string,
    'last_name': string,
    'email': string,
    'phone_number': string,
    'created_at': Date,
    'email_verified_at': Date
    'is_admin': boolean,
};

export interface UserSummary {
    'id': number,
    'first_name': string,
    'last_name': string,
}

const baseUserStore = storeModuleFactory<User>('/users')

export const userStore = {
    getters: {...baseUserStore.getters,
        getAdmins: () => computed(() =>
            Object.values(baseUserStore.getters.all.value)
            .filter(user => user.is_admin === true))
    },
    setters: {...baseUserStore.setters},
    actions: {...baseUserStore.actions,
        fetchAdmins: async () => {
            const {data} = await getRequest(`users/admins`);
            if (!data) return;
            baseUserStore.setters.setAll(data);
        }
    }
}