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
    kind?: 'expense';
    amount: string;
    amount_formatted: string;
    note: string | null;
    category: CategoryOption;
};

export type TodayIncome = {
    id: number;
    kind?: 'income';
    type: string;
    amount: string;
    amount_formatted: string;
    note: string | null;
};

export type TodayMoneyEntry = {
    id: number;
    kind?: 'savings' | 'debt';
    account: string;
    amount: string;
    amount_formatted: string;
    note: string | null;
};

export type TodayDate = {
    iso: string;
    weekday: string;
    label: string;
};
