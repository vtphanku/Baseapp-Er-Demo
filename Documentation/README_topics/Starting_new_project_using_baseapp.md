------------------------------------------------------------
Starting a new project using BaseApp
------------------------------------------------------------

###### DV: @version 0.0.0.A_012_747f5b7_2022-05-19_13:44:08

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]
##### References:
- [Mirroring a repository]

Follow the instructions below to start a new project and or how to push to a specific branch that in an existing
repository.

- [Mirror into a new project](#new_project)
- [Mirror into a branch in an existing project](#exsisting_project)

<a name="new_project"></a>
## Mirror into a new project

1) Log in to [VT Gitlab] and create a new repository. Make sure to initialize the repository with a README.
2) Navigate to the newly created remote repository on [VT Gitlab].
3) Open the `Protected Branches` configuration section under `Settings` -> `Repository` on the left side of the [VT Gitlab] site.
4) Flip the `Allowed to force push` switch on the `main` branch so that it is active.
5) Clone the [BaseApp] onto your local development environment.
    1) Use the following command to clone the [BaseApp] repository onto your local development environment. 
   ```bash
   git clone --bare https://code.vt.edu/VTStudentAffairs/baseapp.git
   ```
    2) Change directory into the cloned repository.
   ```bash
   cd ./baseapp.git
   ```
    3) Execute a Git push with the mirror flag to the new repository using the SSH clone link for the new repository.
       Replace the <Gitlab SSH clone link> with the actual link from [VT Gitlab].
   ```bash
   git push --mirror <Gitlab SSH clone link>
   ```
    4) Change directory to parent directory of the bare local repository.
   ```bash
   cd ..
   ```
    5) Remove the bare local repository from your local.
   ```bash
   rm -rf ./baseapp.git
   ```
6) Flip the `Allowed to force push` switch on the `main` branch so that it is inactive.
7) Clone the newly created remote repository as you normally would. 

<a name="exsisting_project"></a>
## Mirror into a branch in an existing project


[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>

[VT Gitlab]: <https://code.vt.edu>

[Mirroring a repository]: <https://docs.github.com/en/repositories/creating-and-managing-repositories/duplicating-a-repository>

[BaseApp]: <https://code.vt.edu/VTStudentAffairs/baseapp>