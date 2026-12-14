export const formatDate = (inputDate: Date): string => {
    const date = new Date(inputDate)
    return date.toLocaleDateString() + " " + date.toLocaleTimeString()
}