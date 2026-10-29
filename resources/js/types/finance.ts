export type CategoryBucket = 'needs' | 'wants';

export type CategoryOption = {
    id: number | null;
    key: string;
    name: string;
    bucket: CategoryBucket;
    bucket_label: string;
};

export type TodayExpense = {
    id: number;
    amount: string;
    amount_formatted: string;
    note: string | null;
    category: CategoryOption;
};

export type TodayDate = {
    iso: string;
    weekday: string;
    label: string;
};
