#include <iostream>
#include <fstream>
#include <iomanip>
#include <cmath>

using namespace std;

double f(double x)
{
    return exp(2.0 - x) + x * atan(x)
           - 0.5 * log(1.0 + x * x);
}

int main()
{
    double a = 0.9;
    double b = 2.9;
    const double sigma = 0.001;
    const double epsilon = 0.0001;

    int k = 0;
    int Nf = 0;

    ofstream fout("result.txt");
    fout << fixed << setprecision(6);

    fout << "k\tx1\tx2\tf(x1)\tf(x2)\t[a; b]\tL\n";
    fout << 0 << "\t-\t-\t-\t-\t["
         << a << "; " << b << "]\t" << b - a << '\n';

    while (b - a > sigma)
    {
        double x1 = (a + b) / 2.0 - epsilon / 2.0;
        double x2 = x1 + epsilon;
        double f1 = f(x1);
        double f2 = f(x2);
        Nf += 2;

        if (f1 < f2)
        {
            b = x2;
        }
        else if (f1 > f2)
        {
            a = x1;
        }
        else
        {
            a = x1;
            b = x2;
        }

        ++k;
        fout << k << '\t' << x1 << '\t' << x2 << '\t'
             << f1 << '\t' << f2 << "\t["
             << a << "; " << b << "]\t" << b - a << '\n';
    }

    double xMin = (a + b) / 2.0;

    fout << "\nx* = " << xMin << '\n';
    fout << "f(x*) = " << f(xMin) << '\n';
    fout << "Number of iterations = " << k << '\n';
    fout << "Number of function evaluations = " << Nf << '\n';

    cout << fixed << setprecision(6);
    cout << "x* = " << xMin << '\n';
    cout << "f(x*) = " << f(xMin) << '\n';
    cout << "Number of iterations = " << k << '\n';
    cout << "Number of function evaluations = " << Nf << '\n';

    fout.close();
    return 0;
}
