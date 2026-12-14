import { patchRequest } from "../../services/http/index.js";
import { storeModuleFactory } from "../../services/store.ts";
import { UserSummary } from "../users/store.js";

export interface Ticket {
    'id': number
    'title': string,
    'body': string,
    'created_at' : Date,
    'updated_at' : Date,
    'category_ids': Array<number>,
    'status_id' : number,
    'creator' : UserSummary,
    'assignee'? : UserSummary
}



const baseTicketStore = storeModuleFactory<Ticket>('tickets')

export const ticketStore = {
    getters: {...baseTicketStore.getters},
    setters: {...baseTicketStore.setters},
    actions: {...baseTicketStore.actions,
        assign: async (ticketId: number, assignee_id: number) => {
            const assignee = {'assignee_id' : assignee_id}
            const { data } = await patchRequest(`tickets/${ticketId}/assignee`, assignee)
            if (!data) return;
            baseTicketStore.setters.set(data);
        },
        updateStatus: async (ticketId: number, status_id: number) => {
            const status = {'status_id' : status_id}
            const { data } = await patchRequest(`tickets/${ticketId}/status`, status)
            if (!data) return;
            baseTicketStore.setters.set(data);
        }
    }
}