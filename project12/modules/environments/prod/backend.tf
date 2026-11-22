terraform {
  backend "s3" {
    bucket       = "project11-terraform-state-253291597598-ap-south-1"
    key          = "prod/terraform.tfstate"
    region       = "ap-south-1"
    encrypt      = true
    use_lockfile = true
  }
}
