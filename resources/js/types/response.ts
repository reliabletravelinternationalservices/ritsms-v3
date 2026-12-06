export interface Response<T> {
    success: boolean
    error?: unknown
    data?:  T
}

export type ValidationErrors = Record<string, string[]>