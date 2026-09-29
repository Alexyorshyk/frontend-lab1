
import os
import time
import logging
import threading
import multiprocessing
from typing import List, Tuple, Dict, Any, Optional


def configure_logging(filename='variant12_console_output.txt'):
    logger = logging.getLogger()
    logger.setLevel(logging.INFO)
    if not logger.handlers:
        formatter = logging.Formatter('%(asctime)s [%(levelname)s] %(message)s')
        fh = logging.FileHandler(filename, mode='a', encoding='utf-8')
        fh.setFormatter(formatter)
        logger.addHandler(fh)
    return logger


def process_matrix_task(args: Tuple[int, int]) -> Dict[str, Any]:
    size, seed = args
    rows = cols = size
    sr = seed % rows
    sc = (seed * 7 + 13) % cols
    pivot = 900_000
    col_max = [-10**18] * cols
    row_info = []
    for i in range(rows):
        min_val = 10**18
        candidate_cols = []
        i_term = i * 73856093
        for j in range(cols):
            if i == sr and j == sc:
                val = pivot
            elif i == sr:
                val = pivot + 1 + ((j + seed) % 1000)
            elif j == sc:
                val = pivot - 1 - ((i + seed) % 1000)
            else:
                val = ((i_term ^ (j * 19349663) ^ (seed * 83492791)) % 800_000) - 400_000
            if val > col_max[j]:
                col_max[j] = val
            if val < min_val:
                min_val = val
                candidate_cols = [j]
            elif val == min_val:
                candidate_cols.append(j)
        row_info.append((min_val, candidate_cols))
    saddle_points = []
    for i, (min_val, candidate_cols) in enumerate(row_info):
        for j in candidate_cols:
            if min_val == col_max[j]:
                saddle_points.append((i, j, min_val))
    return {'seed': seed, 'size': size, 'count': len(saddle_points), 'sample': saddle_points[:3]}


class MatrixSaddlePointAnalyzer:
    def __init__(self, worker_limit: Optional[int] = None):
        configure_logging()
        self.worker_limit = worker_limit or (os.cpu_count() or 2)

    def prepare_tasks(self, matrix_count: int, size: int):
        return [(size, seed) for seed in range(matrix_count)]

    def run_sequential(self, tasks):
        start = time.perf_counter(); results=[]
        for index, task in enumerate(tasks, start=1):
            logging.info(f'SEQUENTIAL: запуск задачі {index}/{len(tasks)} (size={task[0]}, seed={task[1]})')
            results.append(process_matrix_task(task))
            logging.info(f'SEQUENTIAL: завершено задачу {index}/{len(tasks)}')
        return time.perf_counter()-start, results

    def run_threading(self, tasks):
        start = time.perf_counter(); results=[None]*len(tasks); lock=threading.Lock(); threads=[]
        def worker(idx, task):
            logging.info(f'THREADING: старт потоку T{idx} (size={task[0]}, seed={task[1]})')
            result = process_matrix_task(task)
            with lock:
                results[idx] = result
            logging.info(f'THREADING: завершення потоку T{idx}')
        for idx, task in enumerate(tasks):
            t=threading.Thread(target=worker, args=(idx, task), name=f'T{idx}')
            threads.append(t); t.start()
        for t in threads:
            t.join()
        return time.perf_counter()-start, results

    def run_multiprocessing(self, tasks):
        start = time.perf_counter(); workers = min(self.worker_limit, len(tasks))
        logging.info(f'MULTIPROCESSING: запуск пулу процесів, processes={workers}')
        with multiprocessing.Pool(processes=workers) as pool:
            results = pool.map(process_matrix_task, tasks)
            pool.close(); pool.join()
        logging.info('MULTIPROCESSING: пул процесів завершив роботу')
        return time.perf_counter()-start, results

if __name__ == '__main__':
    app = MatrixSaddlePointAnalyzer()

    tasks = app.prepare_tasks(matrix_count=10, size=1500)

    seq_time, seq_res = app.run_sequential(tasks)
    thr_time, thr_res = app.run_threading(tasks)
    mp_time, mp_res = app.run_multiprocessing(tasks)

    print("\n=== РЕЗУЛЬТАТИ ===")
    print(f"Sequential: {seq_time:.4f} сек, знайдено точок: {sum(x['count'] for x in seq_res)}")
    print(f"Threading: {thr_time:.4f} сек, знайдено точок: {sum(x['count'] for x in thr_res)}")
    print(f"Multiprocessing: {mp_time:.4f} сек, знайдено точок: {sum(x['count'] for x in mp_res)}")
