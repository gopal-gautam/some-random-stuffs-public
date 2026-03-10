package main
import "fmt"

func main() {
    results := []string{"w", "l", "w", "d", "w", "l", "l", "l", "d", "d", "w", "l", "w", "d"}

    var last_match_result string

    fmt.Scanln(&last_match_result)

	results = append(results, last_match_result)

    score_map := map[string]int {
        "w": 3
		"d": 1
		"l": 0
    }

	var total_score int
	for _, r := range results {
		total_score += score_map[r]
	}

	fmt.Println(total_score)
    
    
}


func evenSumSync(from, to int, out chan int) {
	result := 0
	for i := from; i <= to; i++ {
		if i%2 == 0 {
			result += i
		}
	}
	out <- result

}
func evenSqrSumSync(from, to int, out chan int) {
	result := 0
	for i := from; i<= to; i++ {
		if i%2 == 0 {
			result += i*i
		}
	}
	out <- result

}

func run_this() {
	evenSumChan := make(chan int)
	evenSqrSumChan := make(chan int)

	go evenSumSync(0, 100, evenSumChan)
	go evenSqrSumSync(0, 100, evenSqrSumChan)

	fmt.Println(<-evenSumChan + <- evenSqrSumChan)

}