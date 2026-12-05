export interface CareerEventCatalogItem {
    key: string;
    name: string;
    category: 'trainee' | 'scenario' | 'support';
    category_label: string;
    owner: string;
    kind: string;
    stage: number | null;
    scheduled_turn: number | null;
    schedule: string | null;
    status: 'recorded' | 'observed' | 'inferred' | 'ambiguous' | 'upcoming' | 'possible';
    status_label: string;
    evidence: string;
    note: string | null;
    skills: {
        export_id: number;
        name: string;
        state: string;
        hint_level: number | null;
        source: string;
    }[];
    source_url: string;
    source_section: string;
    report_source: string | null;
}

export interface SupportEventCatalog {
    items: CareerEventCatalogItem[];
    covered: boolean;
    recorded_deck: boolean;
    chain_completed: number;
    chain_length: number;
}
